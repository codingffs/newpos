<?php
namespace App\Http\Controllers\API;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use App\Utils\Util;

use App\AccountTransaction;


use App\Business;
use App\BusinessLocation;
use App\Contact;
use App\CustomerGroup;
use App\Product;
use App\PurchaseLine;
use App\TaxRate;
use App\Transaction;
use App\User;
use App\Utils\BusinessUtil;

use App\Utils\ModuleUtil;
use App\Utils\ProductUtil;
use App\Utils\TransactionUtil;
use App\Media;

use App\Variation;
use Auth;

class APIPurchaseOrderController extends Controller
{
    /**
     * All Utils instance.
     *
     */
    protected $productUtil;
    protected $transactionUtil;
    protected $moduleUtil;

    /**
     * Constructor
     *
     * @param ProductUtils $product
     * @return void
     */
    public function __construct(ProductUtil $productUtil, TransactionUtil $transactionUtil, BusinessUtil $businessUtil, ModuleUtil $moduleUtil)
    {
        $this->productUtil = $productUtil;
        $this->transactionUtil = $transactionUtil;
        $this->businessUtil = $businessUtil;
        $this->moduleUtil = $moduleUtil;

        $this->purchaseOrderStatuses = [
            'ordered' => [
                'label' => __('lang_v1.ordered'),
                'class' => 'bg-info'
            ],
            'partial' => [
                'label' => __('lang_v1.partial'),
                'class' => 'bg-yellow'
            ],
            'completed' => [
                'label' => __('restaurant.completed'),
                'class' => 'bg-green'
            ]
        ];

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
      $purchase_orders = Transaction::leftJoin('contacts', 'transactions.contact_id', '=', 'contacts.id')
                    ->join(
                        'business_locations AS BS',
                        'transactions.location_id',
                        '=',
                        'BS.id'
                    )
                    ->leftJoin('purchase_lines as pl', 'transactions.id', '=', 'pl.transaction_id')
                    ->leftJoin('users as u', 'transactions.created_by', '=', 'u.id')
                    ->where('transactions.business_id', $business_id)
                    ->where('transactions.type', 'purchase_order')
                    ->select(
                        'transactions.id',
                        'transactions.document',
                        'transactions.transaction_date',
                        'transactions.ref_no',
                        'transactions.status',
                        'contacts.name',
                        'contacts.supplier_business_name',
                        'transactions.final_total',
                        'BS.name as location_name',
                        'transactions.pay_term_number',
                        'transactions.pay_term_type',
                        'transactions.shipping_status',
                        DB::raw("CONCAT(COALESCE(u.surname, ''),' ',COALESCE(u.first_name, ''),' ',COALESCE(u.last_name,'')) as added_by"),
                        DB::raw('SUM(pl.quantity - pl.po_quantity_purchased) as po_qty_remaining')
                    )
                    ->groupBy('transactions.id');
                    // $permitted_locations = Auth::guard('api')->user()->permitted_locations();
                    // if ($permitted_locations != 'all') {
                    //     $purchase_orders->whereIn('transactions.location_id', $permitted_locations);
                    // }
        
                    // if (!empty(request()->supplier_id)) {
                    //     $purchase_orders->where('contacts.id', request()->supplier_id);
                    // }
                    // if (!empty(request()->location_id)) {
                    //     $purchase_orders->where('transactions.location_id', request()->location_id);
                    // }
        
                    // if (!empty(request()->status)) {
                    //     $purchase_orders->where('transactions.status', request()->status);
                    // }
        
                    // if (!empty(request()->from_dashboard)) {
                    //     $purchase_orders->where('transactions.status', '!=', 'completed')
                    //         ->orHavingRaw('po_qty_remaining > 0');
                    // }
        
                    // if (!empty(request()->start_date) && !empty(request()->end_date)) {
                    //     $start = request()->start_date;
                    //     $end =  request()->end_date;
                    //     $purchase_orders->whereDate('transactions.transaction_date', '>=', $start)
                    //                 ->whereDate('transactions.transaction_date', '<=', $end);
                    // }
        
                    // if (!auth()->user()->can('purchase_order.view_all') && auth()->user()->can('purchase_order.view_own')) {
                    //     $purchase_orders->where('transactions.created_by', request()->session()->get('user.id'));
                    // }
        
                    // if (!empty(request()->input('shipping_status'))) {
                    //     $purchase_orders->where('transactions.shipping_status', request()->input('shipping_status'));
                    // }                  
                  if (Auth::guard('api')->user()->user_type !=='superadmin' ) {        
                    $purchase_orders->where('transactions.created_by', Auth::guard('api')->user()->id);
                  }
                  $purchase_orders = $purchase_orders->where('transactions.is_delete_status', 'n')->latest('transactions.id')->get();                    
                  $response["success"] = true;
        $response["output"] = $purchase_orders;
        $response["status"] = 200;
        $response["message"] = 'Purchase List';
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
      $purchase = Transaction::where('business_id', $business_id)
      ->where('id', $id)
      ->with(
            'contact',
            'purchase_lines',
            'purchase_lines.product',
            'purchase_lines.product.unit',
            'purchase_lines.variations',
            'purchase_lines.variations.product_variation',
            'purchase_lines.sub_unit',
            'location',
            'tax'
        )
      ->firstOrFail();
       $response["success"] = true;
        $response["output"] = $purchase;
        $response["status"] = 200;
        $response["message"] = 'Purchase Order Details';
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
          'contact_id' => 'required',
          'transaction_date' => 'required',
          'total_before_tax' => 'required',
          'location_id' => 'required',
          'final_total' => 'required',
          'document' => 'file|max:'. (config('constants.document_size_limit') / 1000)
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
        // try {
          $business_id =Auth::guard('api')->user()->business_id;
          $user_id =Auth::guard('api')->user()->id;
          
            $transaction_data = $request->only([ 'ref_no', 'status', 'contact_id', 'transaction_date', 'total_before_tax', 'location_id','discount_type', 'discount_amount','tax_id', 'tax_amount', 'shipping_details', 'shipping_charges', 'final_total', 'additional_notes', 'exchange_rate', 'pay_term_number', 'pay_term_type', 'purchase_order_ids']);
          
            $exchange_rate = $transaction_data['exchange_rate'];
            if ($request->has('shipping_custom_field_1')) {
              $transaction_data['shipping_custom_field_1'] = $request->input('shipping_custom_field_1');
          }
          if ($request->has('shipping_custom_field_2')) {
              $transaction_data['shipping_custom_field_2'] = $request->input('shipping_custom_field_2');
          }
          if ($request->has('shipping_custom_field_3')) {
              $transaction_data['shipping_custom_field_3'] = $request->input('shipping_custom_field_3');
          }
          if ($request->has('shipping_custom_field_4')) {
              $transaction_data['shipping_custom_field_4'] = $request->input('shipping_custom_field_4');
          }
          if ($request->has('shipping_custom_field_5')) {
              $transaction_data['shipping_custom_field_5'] = $request->input('shipping_custom_field_5');
          }

          $enable_product_editing = Auth::guard('api')->user()->business->enable_editing_product_from_purchase;

          $currency_details = $this->transactionUtil->purchaseCurrencyDetails($business_id);

          //unformat input values
          $transaction_data['total_before_tax'] = $this->productUtil->num_uf($transaction_data['total_before_tax'], $currency_details)*$exchange_rate;

          // If discount type is fixed them multiply by exchange rate, else don't
          if ($transaction_data['discount_type'] == 'fixed') {
              $transaction_data['discount_amount'] = $this->productUtil->num_uf($transaction_data['discount_amount'], $currency_details)*$exchange_rate;
          } elseif ($transaction_data['discount_type'] == 'percentage') {
              $transaction_data['discount_amount'] = $this->productUtil->num_uf($transaction_data['discount_amount'], $currency_details);
          } else {
              $transaction_data['discount_amount'] = 0;
          }

          $transaction_data['tax_amount'] = $this->productUtil->num_uf($transaction_data['tax_amount'], $currency_details)*$exchange_rate;
          $transaction_data['shipping_charges'] = $this->productUtil->num_uf($transaction_data['shipping_charges'], $currency_details)*$exchange_rate;
          $transaction_data['final_total'] = $this->productUtil->num_uf($transaction_data['final_total'], $currency_details)*$exchange_rate;

          $transaction_data['business_id'] = $business_id;
          $transaction_data['created_by'] = $user_id;
          $transaction_data['type'] = 'purchase_order';
          $transaction_data['status'] = 'ordered';
          $transaction_data['transaction_date'] = $this->productUtil->uf_date($transaction_data['transaction_date'], true,'api');

          //upload document
          $transaction_data['document'] = $this->transactionUtil->uploadFile($request, 'document', 'documents');
          
          DB::beginTransaction();

          //Update reference count
          $ref_count = $this->productUtil->setAndGetReferenceCount($transaction_data['type'],$business_id);
          //Generate reference number
          if (empty($transaction_data['ref_no'])) {
              $transaction_data['ref_no'] = $this->productUtil->generateReferenceNumber($transaction_data['type'], $ref_count);
          }

          $transaction = Transaction::create($transaction_data);

          //Upload Shipping documents
          Media::uploadMedia($business_id, $transaction, $request, 'shipping_documents', false, 'shipping_document');
          
          $purchase_lines = [];
          $purchases = $request->input('purchases');

          $this->productUtil->createOrUpdatePurchaseLines($transaction, $purchases, $currency_details, $enable_product_editing);
 
          $this->transactionUtil->activityLog($transaction, 'added api');
          
          DB::commit();
          
            $response["success"] = true;
            $response["output"] = $transaction;
            $response["status"] = 200;
            $response["message"] = __('lang_v1.added_success');
            $response["error"] = '';  
            DB::commit();
            return response()->json($response, $response["status"]);         
        // } catch (\Throwable $th) {
        //   DB::rollBack();
        //     $response["error"] = $th->getMessage();            
        //     return response()->json($response, $response["status"]);
        // }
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
            $transaction = Transaction::findOrFail($id);
            $validator = Validator::make($request->all(), [
              'contact_id' => 'required',
              'transaction_date' => 'required',
              'total_before_tax' => 'required',
              'location_id' => 'required',
              'final_total' => 'required',
              'document' => 'file|max:'. (config('constants.document_size_limit') / 1000)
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

            $transaction = Transaction::findOrFail($id);
            $currency_details = $this->transactionUtil->purchaseCurrencyDetails($business_id);

            $update_data = $request->only([ 'ref_no', 'contact_id',
                            'transaction_date', 'total_before_tax',
                            'discount_type', 'discount_amount', 'tax_id',
                            'tax_amount', 'shipping_details',
                            'shipping_charges', 'final_total',
                            'additional_notes', 'exchange_rate', 'pay_term_number', 'pay_term_type', 'shipping_address', 'shipping_status', 'delivered_to']);

            $update_data['shipping_custom_field_1'] = $request->has('shipping_custom_field_1') ? $request->input('shipping_custom_field_1') : null;
            $update_data['shipping_custom_field_2'] = $request->has('shipping_custom_field_2') ? $request->input('shipping_custom_field_2') : null;
            $update_data['shipping_custom_field_3'] = $request->has('shipping_custom_field_3') ? $request->input('shipping_custom_field_3') : null;
            $update_data['shipping_custom_field_4'] = $request->has('shipping_custom_field_4') ? $request->input('shipping_custom_field_4') : null;
            $update_data['shipping_custom_field_5'] = $request->has('shipping_custom_field_5') ? $request->input('shipping_custom_field_5') : null;

            $exchange_rate = $update_data['exchange_rate'];

            //Reverse exchage rate and save
            //$update_data['exchange_rate'] = number_format(1 / $update_data['exchange_rate'], 2);

            $update_data['transaction_date'] = $this->productUtil->uf_date($update_data['transaction_date'], true,'api');

            //unformat input values
            $update_data['total_before_tax'] = $this->productUtil->num_uf($update_data['total_before_tax'], $currency_details) * $exchange_rate;

            // If discount type is fixed them multiply by exchange rate, else don't
            if ($update_data['discount_type'] == 'fixed') {
                $update_data['discount_amount'] = $this->productUtil->num_uf($update_data['discount_amount'], $currency_details) * $exchange_rate;
            } elseif ($update_data['discount_type'] == 'percentage') {
                $update_data['discount_amount'] = $this->productUtil->num_uf($update_data['discount_amount'], $currency_details);
            } else {
                $update_data['discount_amount'] = 0;
            }

            $update_data['tax_amount'] = $this->productUtil->num_uf($update_data['tax_amount'], $currency_details) * $exchange_rate;
            $update_data['shipping_charges'] = $this->productUtil->num_uf($update_data['shipping_charges'], $currency_details) * $exchange_rate;
            $update_data['final_total'] = $this->productUtil->num_uf($update_data['final_total'], $currency_details) * $exchange_rate;
            //unformat input values ends

            //upload document
            $document_name = $this->transactionUtil->uploadFile($request, 'document', 'documents');
            if (!empty($document_name)) {
                $update_data['document'] = $document_name;
            }

            $transaction_before = $transaction->replicate();

            DB::beginTransaction();

            //update transaction
            $transaction->update($update_data);

            Media::uploadMedia($business_id, $transaction, $request, 'shipping_documents', false, 'shipping_document');

            $purchases = $request->input('purchases');

            $delete_purchase_lines = $this->productUtil->createOrUpdatePurchaseLines($transaction, $purchases, $currency_details, false);

            $this->transactionUtil->updatePurchaseOrderStatus([$transaction->id]);

            $this->transactionUtil->activityLog($transaction, 'edited', $transaction_before);

            $response["success"] = true;
            $response["output"] = $transaction;
            $response["status"] = 200;
            $response["message"] = __('purchase.purchase_update_success');
            $response["error"] = '';  
            DB::commit();
            return response()->json($response, $response["status"]);         
        } catch (\Throwable $th) {
          DB::rollBack();
            $response["error"] = $th->getMessage();            
            return response()->json($response, $response["status"]);
        }

        return redirect('purchases')->with('status', $output);
    }
}
