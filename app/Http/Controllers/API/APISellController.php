<?php
namespace App\Http\Controllers\API;
use App\Account;
use App\Business;
use App\BusinessLocation;
use App\Contact;
use App\CustomerGroup;
use App\InvoiceScheme;
use App\SellingPriceGroup;
use App\TaxRate;
use App\Transaction;
use App\TransactionSellLine;
use App\TypesOfService;
use App\User;
use App\Utils\BusinessUtil;
use App\Utils\ContactUtil;
use App\Utils\ModuleUtil;
use App\Utils\ProductUtil;
use App\Utils\TransactionUtil;
use App\Warranty;
use DB;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use App\Product;
use App\Media;
use Spatie\Activitylog\Models\Activity;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Validator;

use Auth;

class APISellController extends Controller
{
    public function __construct(ContactUtil $contactUtil, BusinessUtil $businessUtil, TransactionUtil $transactionUtil, ModuleUtil $moduleUtil, ProductUtil $productUtil)
    {
        $this->contactUtil = $contactUtil;
        $this->businessUtil = $businessUtil;
        $this->transactionUtil = $transactionUtil;
        $this->moduleUtil = $moduleUtil;
        $this->productUtil = $productUtil;

        $this->dummyPaymentLine = ['method' => '', 'amount' => 0, 'note' => '', 'card_transaction_number' => '', 'card_number' => '', 'card_type' => '', 'card_holder_name' => '', 'card_month' => '', 'card_year' => '', 'card_security' => '', 'cheque_number' => '', 'bank_account_number' => '',
        'is_return' => 0, 'transaction_no' => ''];

        $this->shipping_status_colors = [
            'ordered' => 'bg-yellow',
            'packed' => 'bg-info',
            'shipped' => 'bg-navy',
            'delivered' => 'bg-green',
            'cancelled' => 'bg-red',
        ];
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {  
        $response = [
        "success" => false,
        "message" => "",
        "status" => 400,
        "output" => [],
        "error" => ""
      ];
          $business_id =Auth::guard('api')->user()->business_id;
          
          $payment_types = $this->transactionUtil->payment_types(null, true, $business_id);
          $with = [];
          $shipping_statuses = $this->transactionUtil->shipping_statuses();

          $sale_type = !empty(request()->input('sale_type')) ? request()->input('sale_type') : 'sell';

          $sells = $this->transactionUtil->getListSells($business_id, $sale_type);

          $permitted_locations = Auth::guard('api')->user()->permitted_locations();
          if ($permitted_locations != 'all') {
              $sells->whereIn('transactions.location_id', $permitted_locations);
          }

          //Add condition for created_by,used in sales representative sales report
          if (request()->has('created_by')) {
              $created_by = request()->get('created_by');
              if (!empty($created_by)) {
                  $sells->where('transactions.created_by', $created_by);
              }
          }
 

          if (!empty(request()->input('payment_status')) && request()->input('payment_status') != 'overdue') {
              $sells->where('transactions.payment_status', request()->input('payment_status'));
          } elseif (request()->input('payment_status') == 'overdue') {
              $sells->whereIn('transactions.payment_status', ['due', 'partial'])
                  ->whereNotNull('transactions.pay_term_number')
                  ->whereNotNull('transactions.pay_term_type')
                  ->whereRaw("IF(transactions.pay_term_type='days', DATE_ADD(transactions.transaction_date, INTERVAL transactions.pay_term_number DAY) < CURDATE(), DATE_ADD(transactions.transaction_date, INTERVAL transactions.pay_term_number MONTH) < CURDATE())");
          }

          //Add condition for location,used in sales representative expense report
          if (request()->has('location_id')) {
              $location_id = request()->get('location_id');
              if (!empty($location_id)) {
                  $sells->where('transactions.location_id', $location_id);
              }
          }

          if (!empty(request()->input('rewards_only')) && request()->input('rewards_only') == true) {
              $sells->where(function ($q) {
                  $q->whereNotNull('transactions.rp_earned')
                  ->orWhere('transactions.rp_redeemed', '>', 0);
              });
          }

          if (!empty(request()->customer_id)) {
              $customer_id = request()->customer_id;
              $sells->where('contacts.id', $customer_id);
          }
          if (!empty(request()->start_date) && !empty(request()->end_date)) {
              $start = request()->start_date;
              $end =  request()->end_date;
              $sells->whereDate('transactions.transaction_date', '>=', $start)
                          ->whereDate('transactions.transaction_date', '<=', $end);
          }

          //Check is_direct sell
          if ($request->is_direct_sale == 1) {
              $is_direct_sale = $request->is_direct_sale;
              if ($request->is_direct_sale == 0) {
                  $sells->where('transactions.is_direct_sale', 0);
                  $sells->whereNull('transactions.sub_type');
              }
          }

          //Add condition for commission_agent,used in sales representative sales with commission report
          if (request()->has('commission_agent')) {
              $commission_agent = request()->get('commission_agent');
              if (!empty($commission_agent)) {
                  $sells->where('transactions.commission_agent', $commission_agent);
              }
          }

         

          if (request()->only_subscriptions) {
              $sells->where(function ($q) {
                  $q->whereNotNull('transactions.recur_parent_id')
                      ->orWhere('transactions.is_recurring', 1);
              });
          }

          if (!empty(request()->list_for) && request()->list_for == 'service_staff_report') {
              $sells->whereNotNull('transactions.res_waiter_id');
          }

          if (!empty(request()->res_waiter_id)) {
              $sells->where('transactions.res_waiter_id', request()->res_waiter_id);
          }

          if (!empty(request()->input('sub_type'))) {
              $sells->where('transactions.sub_type', request()->input('sub_type'));
          }

          if (!empty(request()->input('created_by'))) {
              $sells->where('transactions.created_by', request()->input('created_by'));
          }

          if (!empty(request()->input('status'))) {
              $sells->where('transactions.status', request()->input('status'));
          }

          if (!empty(request()->input('sales_cmsn_agnt'))) {
              $sells->where('transactions.commission_agent', request()->input('sales_cmsn_agnt'));
          }

          if (!empty(request()->input('service_staffs'))) {
              $sells->where('transactions.res_waiter_id', request()->input('service_staffs'));
          }
          $only_shipments = request()->only_shipments == 'true' ? true : false;
          if ($only_shipments) {
              $sells->whereNotNull('transactions.shipping_status');
          }

          if (!empty(request()->input('shipping_status'))) {
              $sells->where('transactions.shipping_status', request()->input('shipping_status'));
          }
          
          if (!empty(request()->input('for_dashboard_sales_order'))) {
              $sells->whereIn('transactions.status', ['partial', 'ordered'])
                  ->orHavingRaw('so_qty_remaining > 0');
          }

          if ($sale_type == 'sales_order') {
              if (Auth::guard('api')->user()->so->view_own) {
                  $sells->where('transactions.created_by', Auth::guard('api')->user()->id);
              }
          }
          
          $sells->groupBy('transactions.id');


          $with[] = 'payment_lines';
          if (!empty($with)) {
              $sells->with($with);
          }

          //$business_details = $this->businessUtil->getDetails($business_id);
          if ($this->businessUtil->isModuleEnabled('subscription')) {
              $sells->addSelect('transactions.is_recurring', 'transactions.recur_parent_id');
          }
                  $sells = $sells->where('transactions.is_delete_status', 'n')->latest('transactions.id')->get();                    
                  $response["success"] = true;
                  $response["output"] = $sells;
                  $response["status"] = 200;
                  $response["message"] = 'Sells List';
                  $response["error"] = '';            
                  return response()->json($response, $response["status"]);
    }
    public function sells_draft_index(Request $request)
    {  
        $response = [
        "success" => false,
        "message" => "",
        "status" => 400,
        "output" => [],
        "error" => ""
      ];
          $business_id =Auth::guard('api')->user()->business_id;
          
          $is_quotation = request()->input('is_quotation', 0);

            $is_woocommerce = $this->moduleUtil->isModuleInstalled('Woocommerce');

            $sells = Transaction::leftJoin('contacts', 'transactions.contact_id', '=', 'contacts.id')
                ->leftJoin('users as u', 'transactions.created_by', '=', 'u.id')
                ->join(
                    'business_locations AS bl',
                    'transactions.location_id',
                    '=',
                    'bl.id'
                )
                ->leftJoin('transaction_sell_lines as tsl', function($join) {
                    $join->on('transactions.id', '=', 'tsl.transaction_id')
                        ->whereNull('tsl.parent_sell_line_id');
                })
                ->where('transactions.business_id', $business_id)
                ->where('transactions.type', 'sell')
                ->where('transactions.status', 'draft')
                ->select(
                    'transactions.id',
                    'transaction_date',
                    'invoice_no',
                    'contacts.name',
                    'contacts.mobile',
                    'contacts.supplier_business_name',
                    'bl.name as business_location',
                    'is_direct_sale',
                    'sub_status',
                    DB::raw('COUNT( DISTINCT tsl.id) as total_items'),
                    DB::raw('SUM(tsl.quantity) as total_quantity'),
                    DB::raw("CONCAT(COALESCE(u.surname, ''), ' ', COALESCE(u.first_name, ''), ' ', COALESCE(u.last_name, '')) as added_by"),
                    'transactions.is_export'
                );
                
            if ($is_quotation == 1) {
                $sells->where('transactions.sub_status', 'quotation');
            }
            $permitted_locations = Auth::guard('api')->user()->permitted_locations();
          if ($permitted_locations != 'all') {
              $sells->whereIn('transactions.location_id', $permitted_locations);
          }

                
            if (!empty(request()->start_date) && !empty(request()->end_date)) {
                $start = request()->start_date;
                $end =  request()->end_date;
                $sells->whereDate('transaction_date', '>=', $start)
                            ->whereDate('transaction_date', '<=', $end);
            }

            if (request()->has('location_id')) {
                $location_id = request()->get('location_id');
                if (!empty($location_id)) {
                    $sells->where('transactions.location_id', $location_id);
                }
            }

            if (request()->has('created_by')) {
                $created_by = request()->get('created_by');
                if (!empty($created_by)) {
                    $sells->where('transactions.created_by', $created_by);
                }
            }

            if (!empty(request()->customer_id)) {
                $customer_id = request()->customer_id;
                $sells->where('contacts.id', $customer_id);
            }

            if ($is_woocommerce) {
                $sells->addSelect('transactions.woocommerce_order_id');
            }

            $sells->groupBy('transactions.id');

                  $sells = $sells->where('transactions.is_delete_status', 'n')->latest('transactions.id')->get();                    
                  $response["success"] = true;
                  $response["output"] = $sells;
                  $response["status"] = 200;
                  $response["message"] = 'Sells List';
                  $response["error"] = '';            
                  return response()->json($response, $response["status"]);
    }
   
    public function show($id)
    {
        $response = [
            "success" => false,
            "message" => "",
            "status" => 400,
            "output" => [],
            "error" => ""
          ];
              $business_id =Auth::guard('api')->user()->business_id;
           
        $transaction = Transaction::where('business_id', $business_id)
        ->where('type', 'sell')
        ->with(['price_group', 'types_of_service'])
        ->findorfail($id);   
        $response["success"] = true;
        $response["output"] = $transaction;
        $response["status"] = 200;
        $response["message"] = 'Sells Details';
        $response["error"] = '';            
        return response()->json($response, $response["status"]);
    }

   

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $response = [
            "success" => false,
            "message" => "",
            "status" => 400,
            "output" => [],
            "error" => ""
        ];
        $validator = Validator::make($request->all(), [
            'status' => 'required',
            'contact_id' => 'required',
            'products' => 'required',
            'discount_type' => 'required',
            'discount_amount' => 'required',
            'tax_rate_id' => 'required',
            'transaction_date' => 'required',
            'location_id' => 'required',
            'final_total' => 'required',
            'sell_document' => 'file|max:'. (config('constants.document_size_limit') / 1000),
            'shipping_documents' => 'file|max:'. (config('constants.document_size_limit') / 1000)
        ]);
        if ($validator->fails()) {
            $errors = $validator->errors()->messages();
            $e=[];
            foreach ( $errors as $key => $error ) {
                $e[] = "$key - {$error[0]}";
            }
            $response["error"] = implode(" ", $e);
            return response()->json($response, $response["status"]);
        }
        try {
            $input = $request->all();
            $input['is_quotation'] = 0;
            //status is send as quotation from Add sales screen.
            if ($input['status'] == 'quotation') {
                $input['status'] = 'draft';
                $input['is_quotation'] = 1;
                $input['sub_status'] = 'quotation';
            } else if ($input['status'] == 'proforma') {
                $input['status'] = 'draft';
                $input['sub_status'] = 'proforma';
            }
            
            //Check Customer credit limit
        $is_credit_limit_exeeded = $this->transactionUtil->isCustomerCreditLimitExeeded($input);
        
        if ($is_credit_limit_exeeded !== false) {
            $credit_limit_amount = $this->transactionUtil->num_f($is_credit_limit_exeeded, true);
            $output = ['success' => 0,
            'msg' => __('lang_v1.cutomer_credit_limit_exeeded', ['credit_limit' => $credit_limit_amount])
        ];
        $response["error"] = __('lang_v1.cutomer_credit_limit_exeeded', ['credit_limit' => $credit_limit_amount]); 
        return response()->json($response, $response["status"]);           
    }
    if (!empty($input['products'])) {
        $business_id = Auth::guard('api')->user()->business_id;
        
        //Check if subscribed or not, then check for users quota
        if (!$this->moduleUtil->isSubscribed($business_id)) {
            return $this->moduleUtil->expiredResponse();
        } elseif (!$this->moduleUtil->isQuotaAvailable('invoices', $business_id)) {
            return $this->moduleUtil->quotaExpiredResponse('invoices', $business_id, action('SellPosController@index'));
        }
        
        $user_id = Auth::guard('api')->user()->id;
        
        $discount = ['discount_type' => $input['discount_type'],
        'discount_amount' => $input['discount_amount']
    ];
    $invoice_total = $this->productUtil->calculateInvoiceTotal($input['products'], $input['tax_rate_id'], $discount);
    
    DB::beginTransaction();
    
    if (empty($request->input('transaction_date'))) {
        $input['transaction_date'] =  \Carbon::now();
    } else {
        $input['transaction_date'] = $this->productUtil->uf_date($request->input('transaction_date'), true,'api');
    }
    
    //Set commission agent
    $input['commission_agent'] = !empty($request->input('commission_agent')) ? $request->input('commission_agent') : null;
    $commsn_agnt_setting = Auth::guard('api')->user()->business->sales_cmsn_agnt;
    if ($commsn_agnt_setting == 'logged_in_user') {
        $input['commission_agent'] = $user_id;
    }
    
    if (isset($input['exchange_rate']) && $this->transactionUtil->num_uf($input['exchange_rate'],null,'api') == 0) {
        $input['exchange_rate'] = 1;
    }
    
    //Customer group details
    $contact_id = $request->get('contact_id', null);
    $cg = $this->contactUtil->getCustomerGroup($business_id, $contact_id);
    $input['customer_group_id'] = (empty($cg) || empty($cg->id)) ? null : $cg->id;
    
    //set selling price group id
    $price_group_id = $request->has('price_group') ? $request->input('price_group') : null;
    
    //If default price group for the location exists
    $price_group_id = $price_group_id == 0 && $request->has('default_price_group') ? $request->input('default_price_group') : $price_group_id;
            
    $input['is_suspend'] = isset($input['is_suspend']) && 1 == $input['is_suspend']  ? 1 : 0;
    if ($input['is_suspend']) {
        $input['sale_note'] = !empty($input['additional_notes']) ? $input['additional_notes'] : null;
    }
    
    //Generate reference number
    if (isset($request->is_recurring) && !empty($request->is_recurring)) {
        //Update reference count
        $ref_count = $this->transactionUtil->setAndGetReferenceCount('subscription',$business_id);
        $input['subscription_no'] = $this->transactionUtil->generateReferenceNumber('subscription', $ref_count);
    }
    
    if (!empty($request->input('invoice_scheme_id'))) {
        $input['invoice_scheme_id'] = $request->input('invoice_scheme_id');
    }
        //Types of service
        if ($this->moduleUtil->isModuleEnabled('types_of_service','api')) {
            $input['types_of_service_id'] = $request->input('types_of_service_id');
            $price_group_id = !empty($request->input('types_of_service_price_group')) ? $request->input('types_of_service_price_group') : $price_group_id;
            $input['packing_charge'] = !empty($request->input('packing_charge')) ?
            $this->transactionUtil->num_uf($request->input('packing_charge'),null,'api') : 0;
            $input['packing_charge_type'] = $request->input('packing_charge_type');
            $input['service_custom_field_1'] = !empty($request->input('service_custom_field_1')) ?
            $request->input('service_custom_field_1') : null;
            $input['service_custom_field_2'] = !empty($request->input('service_custom_field_2')) ?
            $request->input('service_custom_field_2') : null;
            $input['service_custom_field_3'] = !empty($request->input('service_custom_field_3')) ?
            $request->input('service_custom_field_3') : null;
            $input['service_custom_field_4'] = !empty($request->input('service_custom_field_4')) ?
            $request->input('service_custom_field_4') : null;
            $input['service_custom_field_5'] = !empty($request->input('service_custom_field_5')) ?
            $request->input('service_custom_field_5') : null;
            $input['service_custom_field_6'] = !empty($request->input('service_custom_field_6')) ?
            $request->input('service_custom_field_6') : null;
        }
    
            $input['selling_price_group_id'] = $price_group_id;
            //upload document
            $input['document'] = $this->transactionUtil->uploadFile($request, 'sell_document', 'documents');
            
            $transaction = $this->transactionUtil->createSellTransaction($business_id, $input, $invoice_total, $user_id);
            
            //Upload Shipping documents
            Media::uploadMedia($business_id, $transaction, $request, 'shipping_documents', false, 'shipping_document');
            
            
            $this->transactionUtil->createOrUpdateSellLines($transaction, $input['products'], $input['location_id']);
            
            if (!$request->is_direct_sale) {
                //Add change return
                $change_return = $this->dummyPaymentLine;
                $change_return['amount'] = $input['change_return'];
                $change_return['is_return'] = 1;
                $input['payment'][] = $change_return;
            }
            
            $is_credit_sale = isset($input['is_credit_sale']) && $input['is_credit_sale'] == 1 ? true : false;
            
            if (!$transaction->is_suspend && !empty($input['payment']) && !$is_credit_sale) {
                $this->transactionUtil->createOrUpdatePaymentLines($transaction, $input['payment'],null,null,true,'api');
            }
            //Check for final and do some processing.
            if ($input['status'] == 'final') {
                //update product stock
                foreach ($input['products'] as $product) {
                    $decrease_qty = $this->productUtil
                                ->num_uf($product['quantity'],null,'api');                                
                    if (!empty($product['base_unit_multiplier'])) {
                        $decrease_qty = $decrease_qty * $product['base_unit_multiplier'];
                    }

                    if ($product['enable_stock']) {
                        $this->productUtil->decreaseProductQuantity(
                            $product['product_id'],
                            $product['variation_id'],
                            $input['location_id'],
                            $decrease_qty
                        );
                    }

                    if ($product['product_type'] == 'combo') {
                        //Decrease quantity of combo as well.
                        $this->productUtil
                            ->decreaseProductQuantityCombo(
                                $product['combo'],
                                $input['location_id']
                            );
                    }
                }

                //Add payments to Cash Register
                if (!$request->is_direct_sale && !$transaction->is_suspend && !empty($input['payment']) && !$is_credit_sale) {
                    $this->cashRegisterUtil->addSellPayments($transaction, $input['payment']);
                }

                //Update payment status
                $payment_status = $this->transactionUtil->updatePaymentStatus($transaction->id, $transaction->final_total);

                $transaction->payment_status = $payment_status;

                if (Auth::guard('api')->user()->business->enable_rp == 1) {
                    $redeemed = !empty($input['rp_redeemed']) ? $input['rp_redeemed'] : 0;
                    $this->transactionUtil->updateCustomerRewardPoints($contact_id, $transaction->rp_earned, 0, $redeemed);
                }

                //Allocate the quantity from purchase and add mapping of
                //purchase & sell lines in
                //transaction_sell_lines_purchase_lines table
                $business_details = $this->businessUtil->getDetails($business_id);
                $pos_settings = empty($business_details->pos_settings) ? $this->businessUtil->defaultPosSettings() : json_decode($business_details->pos_settings, true);

                $business = ['id' => $business_id,
                                'accounting_method' => Auth::guard('api')->user()->business->accounting_method,
                                'location_id' => $input['location_id'],
                                'pos_settings' => $pos_settings
                            ];
                $this->transactionUtil->mapPurchaseSell($business, $transaction->sell_lines, 'purchase');

                //Auto send notification
                // $whatsapp_link = $this->notificationUtil->autoSendNotification($business_id, 'new_sale', $transaction, $transaction->contact);
            }

            if (!empty($transaction->sales_order_ids)) {
                $this->transactionUtil->updateSalesOrderStatus($transaction->sales_order_ids);
            }

            //Set Module fields
            if (!empty($input['has_module_data'])) {
                $this->moduleUtil->getModuleData('after_sale_saved', ['transaction' => $transaction, 'input' => $input]);
            }

            Media::uploadMedia($business_id, $transaction, $request, 'documents');

            $this->transactionUtil->activityLog($transaction, 'added');

            $msg = trans("sale.pos_sale_added");
            if($input['status'] == 'draft'){
                $msg = ucfirst($input['status']).' '.trans("sale.pos_sale_added");                    
            }
            $receipt = '';
            $invoice_layout_id = $request->input('invoice_layout_id');
            $print_invoice = false;
            // if (!$is_direct_sale) {
            if (!$request->is_direct_sale) {
                if ($input['status'] == 'draft') {
                    $msg = trans("sale.draft_added");

                    if ($input['is_quotation'] == 1) {
                        $msg = trans("lang_v1.quotation_added");
                        $print_invoice = true;
                    }
                } elseif ($input['status'] == 'final') {
                    $print_invoice = true;
                }
            }

            if ($transaction->is_suspend == 1 && empty($pos_settings['print_on_suspend'])) {
                $print_invoice = false;
            }
            if ($print_invoice) {
                $receipt = $this->receiptContent($business_id, $input['location_id'], $transaction->id, null, false, true, $invoice_layout_id);
            }
            // $output = ['success' => 1, 'msg' => $msg, 'receipt' => $receipt ];

            // if (!empty($whatsapp_link)) {
            //     $output['whatsapp_link'] = $whatsapp_link;
            // }
            $response["success"] = true;
            $response["output"] = $transaction;
            $response["status"] = 200;
            $response["message"] = $msg;
            $response["error"] = '';  
            DB::commit();
        }else{
            DB::rollBack();
            $response["error"] = trans("messages.something_went_wrong");             
        }
        return response()->json($response, $response["status"]);         
        } catch (\Throwable $e) {
            DB::rollBack();
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
            $msg = trans("messages.something_went_wrong");
            $response["error"] = $e->getMessage();            
            return response()->json($response, $response["status"]);
        }
    }

   
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
      $response = [
        "success" => false,
        "message" => "",
        "status" => 400,
        "output" => [],
        "error" => ""
      ];
        try {
            $validator = Validator::make($request->all(), [
                'status' => 'required',
                'contact_id' => 'required',
                'products' => 'required',
                'discount_type' => 'required',
                'discount_amount' => 'required',
                'tax_rate_id' => 'required',
                'transaction_date' => 'required',
                'location_id' => 'required',
                'final_total' => 'required',
                'sell_document' => 'file|max:'. (config('constants.document_size_limit') / 1000),
                'shipping_documents' => 'file|max:'. (config('constants.document_size_limit') / 1000)
          ]);
          if ($validator->fails()) {
                $errors = $validator->errors()->messages();
                $e=[];
                foreach ( $errors as $key => $error ) {
                    $e[] = "$key - {$error[0]}";
                }
                $response["error"] = implode(" ", $e);
                return response()->json($response, $response["status"]);
            }
              $business_id =Auth::guard('api')->user()->business_id;
              
              $input = $request->except('_token');

              //status is send as quotation from edit sales screen.
              $input['is_quotation'] = 0;
              if ($input['status'] == 'quotation') {
                  $input['status'] = 'draft';
                  $input['is_quotation'] = 1;
                  $input['sub_status'] = 'quotation';
              } else if ($input['status'] == 'proforma') {
                  $input['status'] = 'draft';
                  $input['sub_status'] = 'proforma';
                  $input['is_quotation'] = 0;
              } else {
                  $input['sub_status'] = null;
                  $input['is_quotation'] = 0;
              }
  
              $is_direct_sale = false;
              if (!empty($input['products'])) {
                  //Get transaction value before updating.
                  $transaction_before = Transaction::find($id);
                  $status_before =  $transaction_before->status;
                  $rp_earned_before = $transaction_before->rp_earned;
                  $rp_redeemed_before = $transaction_before->rp_redeemed;
  
                  if ($transaction_before->is_direct_sale == 1) {
                      $is_direct_sale = true;
                  }
  
                  $sales_order_ids = $transaction_before->sales_order_ids ?? [];
  
                  //Check Customer credit limit
                  $is_credit_limit_exeeded = $transaction_before->type == 'sell' ? $this->transactionUtil->isCustomerCreditLimitExeeded($input, $id) : false;
  
                  if ($is_credit_limit_exeeded !== false) {
                      $credit_limit_amount = $this->transactionUtil->num_f($is_credit_limit_exeeded, true);
                      $output = ['success' => 0,
                                  'msg' => __('lang_v1.cutomer_credit_limit_exeeded', ['credit_limit' => $credit_limit_amount])
                              ];
                    $response["error"] = __('lang_v1.cutomer_credit_limit_exeeded', ['credit_limit' => $credit_limit_amount]); 
                    return response()->json($response, $response["status"]);      
                  }
  
                  //Check if there is a open register, if no then redirect to Create Register screen.
                  if (!$is_direct_sale && $this->cashRegisterUtil->countOpenedRegister() == 0) {
                      return redirect()->action('CashRegisterController@create');
                  }
  
                  $user_id = Auth::guard('api')->user()->id;
                  $commsn_agnt_setting = Auth::guard('api')->user()->business->sales_cmsn_agnt;
  
                  $discount = ['discount_type' => $input['discount_type'],
                                  'discount_amount' => $input['discount_amount']
                              ];
                  $invoice_total = $this->productUtil->calculateInvoiceTotal($input['products'], $input['tax_rate_id'], $discount);
  
                  if (!empty($request->input('transaction_date'))) {
                      $input['transaction_date'] = $this->productUtil->uf_date($request->input('transaction_date'), true,'api');
                  }
  
                  $input['commission_agent'] = !empty($request->input('commission_agent')) ? $request->input('commission_agent') : null;
                  if ($commsn_agnt_setting == 'logged_in_user') {
                      $input['commission_agent'] = $user_id;
                  }
  
                  if (isset($input['exchange_rate']) && $this->transactionUtil->num_uf($input['exchange_rate'],null,'api') == 0) {
                      $input['exchange_rate'] = 1;
                  }
  
                  //Customer group details
                  $contact_id = $request->get('contact_id', null);
                  $cg = $this->contactUtil->getCustomerGroup($business_id, $contact_id);
                  $input['customer_group_id'] = (empty($cg) || empty($cg->id)) ? null : $cg->id;
                  
                  //set selling price group id
                  $price_group_id = $request->has('price_group') ? $request->input('price_group') : null;
                  
                  $input['is_suspend'] = isset($input['is_suspend']) && 1 == $input['is_suspend']  ? 1 : 0;
                  if ($input['is_suspend']) {
                      $input['sale_note'] = !empty($input['additional_notes']) ? $input['additional_notes'] : null;
                    }
  
                  if ($status_before == 'draft' && !empty($request->input('invoice_scheme_id'))) {
                      $input['invoice_scheme_id'] = $request->input('invoice_scheme_id');
                  }
  
                  //Types of service
                  if ($this->moduleUtil->isModuleEnabled('types_of_service')) {
                      $input['types_of_service_id'] = $request->input('types_of_service_id');
                      $price_group_id = !empty($request->input('types_of_service_price_group')) ? $request->input('types_of_service_price_group') : $price_group_id;
                      $input['packing_charge'] = !empty($request->input('packing_charge')) ?
                      $this->transactionUtil->num_uf($request->input('packing_charge'),null,'api') : 0;
                      $input['packing_charge_type'] = $request->input('packing_charge_type');
                      $input['service_custom_field_1'] = !empty($request->input('service_custom_field_1')) ?
                      $request->input('service_custom_field_1') : null;
                      $input['service_custom_field_2'] = !empty($request->input('service_custom_field_2')) ?
                      $request->input('service_custom_field_2') : null;
                      $input['service_custom_field_3'] = !empty($request->input('service_custom_field_3')) ?
                      $request->input('service_custom_field_3') : null;
                      $input['service_custom_field_4'] = !empty($request->input('service_custom_field_4')) ?
                      $request->input('service_custom_field_4') : null;
                      $input['service_custom_field_5'] = !empty($request->input('service_custom_field_5')) ?
                      $request->input('service_custom_field_5') : null;
                      $input['service_custom_field_6'] = !empty($request->input('service_custom_field_6')) ?
                      $request->input('service_custom_field_6') : null;
                  }
  
                  $input['selling_price_group_id'] = $price_group_id;
  
            
                  
  
                  //upload document
                  $document_name = $this->transactionUtil->uploadFile($request, 'sell_document', 'documents');
                  if (!empty($document_name)) {
                      $input['document'] = $document_name;
                  }
  
                  //Begin transaction
                  DB::beginTransaction();
  
                  $transaction = $this->transactionUtil->updateSellTransaction($id, $business_id, $input, $invoice_total, $user_id);
  
                  //Update Sell lines
                  $deleted_lines = $this->transactionUtil->createOrUpdateSellLines($transaction, $input['products'], $input['location_id'], true, $status_before);
  
                  //Update update lines
                  $is_credit_sale = isset($input['is_credit_sale']) && $input['is_credit_sale'] == 1 ? true : false;
  
                  $new_sales_order_ids = $transaction->sales_order_ids ?? [];
                  $sales_order_ids =array_unique(array_merge($sales_order_ids, $new_sales_order_ids));
                  
                  if (!empty($sales_order_ids)) {
                      $this->transactionUtil->updateSalesOrderStatus($sales_order_ids);
                  }
  
                  if (!$is_direct_sale && !$transaction->is_suspend && !$is_credit_sale) {
                      //Add change return
                      $change_return = $this->dummyPaymentLine;
                      $change_return['amount'] = $input['change_return'];
                      $change_return['is_return'] = 1;
                      if (!empty($input['change_return_id'])) {
                          $change_return['id'] = $input['change_return_id'];
                      }
                      $input['payment'][] = $change_return;
  
                      $this->transactionUtil->createOrUpdatePaymentLines($transaction, $input['payment'],null,null,true,'api');
  
                      //Update cash register
                      $this->cashRegisterUtil->updateSellPayments($status_before, $transaction, $input['payment']);
                  }
                  if (Auth::guard('api')->user()->business->enable_rp == 1) {
                      $this->transactionUtil->updateCustomerRewardPoints($contact_id, $transaction->rp_earned, $rp_earned_before, $transaction->rp_redeemed, $rp_redeemed_before);
                  }
                  
                  Media::uploadMedia($business_id, $transaction, $request, 'shipping_documents', false, 'shipping_document');
  
                  if ($transaction->type == 'sell') {
                      
                      //Update payment status
                      $payment_status = $this->transactionUtil->updatePaymentStatus($transaction->id, $transaction->final_total);
                      $transaction->payment_status = $payment_status;
  
                      //Update product stock
                      $this->productUtil->adjustProductStockForInvoice($status_before, $transaction, $input);
  
                      //Allocate the quantity from purchase and add mapping of
                      //purchase & sell lines in
                      //transaction_sell_lines_purchase_lines table
                      $business_details = $this->businessUtil->getDetails($business_id);
                      $pos_settings = empty($business_details->pos_settings) ? $this->businessUtil->defaultPosSettings() : json_decode($business_details->pos_settings, true);
  
                      $business = ['id' => $business_id,
                                      'accounting_method' => Auth::guard('api')->user()->business->accounting_method,
                                      'location_id' => $input['location_id'],
                                      'pos_settings' => $pos_settings
                                  ];
                      $this->transactionUtil->adjustMappingPurchaseSell($status_before, $transaction, $business, $deleted_lines);
                  }
                  
                  $log_properties = [];
                  if (isset($input['repair_completed_on'])) {
                      $completed_on = !empty($input['repair_completed_on']) ? $this->transactionUtil->uf_date($input['repair_completed_on'], true,'api') : null;
                      if ($transaction->repair_completed_on != $completed_on) {
                          $log_properties['completed_on_from'] = $transaction->repair_completed_on;
                          $log_properties['completed_on_to'] = $completed_on;
                      }
                  }
  
                  //Set Module fields
                  if (!empty($input['has_module_data'])) {
                      $this->moduleUtil->getModuleData('after_sale_saved', ['transaction' => $transaction, 'input' => $input]);
                  }
  
                  Media::uploadMedia($business_id, $transaction, $request, 'documents');
  
                  $this->transactionUtil->activityLog($transaction, 'edited', $transaction_before);
  
                  DB::commit();
  
                  if ($request->input('is_save_and_print') == 1) {
                      $url = $this->transactionUtil->getInvoiceUrl($id, $business_id);
                      return redirect()->to($url . '?print_on_load=true');
                  }
                      
                  $msg = '';
                  $receipt = '';
                  $can_print_invoice = Auth::guard('api')->user()->can("print_invoice");
                  $invoice_layout_id = $request->input('invoice_layout_id');
  
                  if ($input['status'] == 'draft' && $input['is_quotation'] == 0) {
                      $msg = trans("sale.draft_added");
                  } elseif ($input['status'] == 'draft' && $input['is_quotation'] == 1) {
                      $msg = trans("lang_v1.quotation_updated");
                      if (!$is_direct_sale && $can_print_invoice) {
                          $receipt = $this->receiptContent($business_id, $input['location_id'], $transaction->id, null, false, true, $invoice_layout_id);
                      } else {
                          $receipt = '';
                      }
                  } elseif ($input['status'] == 'final') {
                      $msg = trans("sale.pos_sale_updated");
                      if (!$is_direct_sale && $can_print_invoice) {
                          $receipt = $this->receiptContent($business_id, $input['location_id'], $transaction->id, null, false, true, $invoice_layout_id);
                      } else {
                          $receipt = '';
                      }
                  }
                  
                $output = ['success' => 1, 'msg' => $msg, 'receipt' => $receipt ];
            } else {
                $output = ['success' => 0,
                            'msg' => trans("messages.something_went_wrong")
                        ];
            }
            unset($transaction['res_table_id']);
            unset($transaction['res_order_status']);
            unset($transaction['res_waiter_id']);
            $response["success"] = true;
            $response["output"] = $transaction;
            $response["status"] = 200;
            $response["message"] = 'Updated Sell record successfully.';
            $response["error"] = '';  
            DB::commit();
            return response()->json($response, $response["status"]);         
        } catch (\Throwable $th) {
          DB::rollBack();
            $response["error"] = $th->getMessage();            
            return response()->json($response, $response["status"]);
        }
    }
}
