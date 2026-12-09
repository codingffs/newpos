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

use App\Variation;
use Auth;

class APIPurchaseController extends Controller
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

        $this->dummyPaymentLine = ['method' => 'cash', 'amount' => 0, 'note' => '', 'card_transaction_number' => '', 'card_number' => '', 'card_type' => '', 'card_holder_name' => '', 'card_month' => '', 'card_year' => '', 'card_security' => '', 'cheque_number' => '', 'bank_account_number' => '',
        'is_return' => 0, 'transaction_no' => ''];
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
      $purchases = $this->transactionUtil->getListPurchases($business_id);
      // $permitted_locations =Auth::guard('api')->user()->permitted_locations();
      // if ($permitted_locations != 'all') {
        //     $purchases->whereIn('transactions.location_id', $permitted_locations);
        // }
        
      // if (!empty(request()->supplier_id)) {
        //     $purchases->where('contacts.id', request()->supplier_id);
        // }
        // if (!empty(request()->location_id)) {
          //     $purchases->where('transactions.location_id', request()->location_id);
          // }
          // if (!empty(request()->input('payment_status')) && request()->input('payment_status') != 'overdue') {
            //     $purchases->where('transactions.payment_status', request()->input('payment_status'));
            // } elseif (request()->input('payment_status') == 'overdue') {
              //     $purchases->whereIn('transactions.payment_status', ['due', 'partial'])
              //         ->whereNotNull('transactions.pay_term_number')
              //         ->whereNotNull('transactions.pay_term_type')
              //         ->whereRaw("IF(transactions.pay_term_type='days', DATE_ADD(transactions.transaction_date, INTERVAL transactions.pay_term_number DAY) < CURDATE(), DATE_ADD(transactions.transaction_date, INTERVAL transactions.pay_term_number MONTH) < CURDATE())");
              // }
              
              // if (!empty(request()->status)) {
                //     $purchases->where('transactions.status', request()->status);
                // }
                
                // if (!empty(request()->start_date) && !empty(request()->end_date)) {
                  //     $start = request()->start_date;
                  //     $end =  request()->end_date;
                  //     $purchases->whereDate('transactions.transaction_date', '>=', $start)
                  //                 ->whereDate('transactions.transaction_date', '<=', $end);
                  // }
                  
                  if (Auth::guard('api')->user()->user_type !=='superadmin' ) {        
                    $purchases->where('transactions.created_by', Auth::guard('api')->user()->id);
                  }
                  $purchases = $purchases->where('transactions.is_delete_status', 'n')->latest('transactions.id')->get();                    
                  $response["success"] = true;
        $response["output"] = $purchases;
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
          'payment_lines',
          'tax'
      )
      ->firstOrFail();
       $response["success"] = true;
        $response["output"] = $purchase;
        $response["status"] = 200;
        $response["message"] = 'Purchase List';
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
        try {
          $business_id =Auth::guard('api')->user()->business_id;
          
            $transaction_data = $request->only([ 'ref_no', 'status', 'contact_id', 'transaction_date', 'total_before_tax', 'location_id','discount_type', 'discount_amount','tax_id', 'tax_amount', 'shipping_details', 'shipping_charges', 'final_total', 'additional_notes', 'exchange_rate', 'pay_term_number', 'pay_term_type', 'purchase_order_ids']);
          
            $exchange_rate = $transaction_data['exchange_rate'];

            //Reverse exchange rate and save it.
            //$transaction_data['exchange_rate'] = $transaction_data['exchange_rate'];

            //TODO: Check for "Undefined index: total_before_tax" issue
            //Adding temporary fix by validating
            $user_id = Auth::guard('api')->user()->id;
            $enable_product_editing = Auth::guard('api')->user()->business->enable_editing_product_from_purchase;

            //Update business exchange rate.
            Business::update_business($business_id, ['p_exchange_rate' => ($transaction_data['exchange_rate'])]);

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
            $transaction_data['type'] = 'purchase';
            $transaction_data['payment_status'] = 'due';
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
            
            $purchase_lines = [];
            $purchases = $request->input('purchases');

            $mtype = in_array('api',$request->route()->getAction('middleware'));
            $this->productUtil->createOrUpdatePurchaseLines($transaction, $purchases, $currency_details, $enable_product_editing,$mtype);
            //Add Purchase payments
            $this->transactionUtil->createOrUpdatePaymentLines($transaction, $request->input('payment'));

            //update payment status
            $this->transactionUtil->updatePaymentStatus($transaction->id, $transaction->final_total);

            if (!empty($transaction->purchase_order_ids)) {
                $this->transactionUtil->updatePurchaseOrderStatus($transaction->purchase_order_ids);
            }
            
            //Adjust stock over selling if found
            $this->productUtil->adjustStockOverSelling($transaction);

            $this->transactionUtil->activityLog($transaction, 'API added');
            $response["success"] = true;
            $response["output"] = $transaction;
            $response["status"] = 200;
            $response["message"] = 'Create Purchase record successfully.';
            $response["error"] = '';  
            DB::commit();
            return response()->json($response, $response["status"]);         
            } catch (\Throwable $th) {
          DB::rollBack();
            $response["error"] = $th->getMessage();            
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
            $transaction = Transaction::findOrFail($id);
            $validator = Validator::make($request->all(), [
              'status' => 'required',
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
            $before_status = $transaction->status;
           $enable_product_editing = Auth::guard('api')->user()->business->enable_editing_product_from_purchase;

            $transaction_before = $transaction->replicate();

            $currency_details = $this->transactionUtil->purchaseCurrencyDetails($business_id);

            $update_data = $request->only([ 'ref_no', 'status', 'contact_id',
                            'transaction_date', 'total_before_tax',
                            'discount_type', 'discount_amount', 'tax_id',
                            'tax_amount', 'shipping_details',
                            'shipping_charges', 'final_total',
                            'additional_notes', 'exchange_rate', 'pay_term_number', 'pay_term_type', 'purchase_order_ids']);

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
            if($request->is_delete_status !=='')
            $update_data['is_delete_status'] = $request->is_delete_status;
            //unformat input values ends

            //upload document
            $document_name = $this->transactionUtil->uploadFile($request, 'document', 'documents');
            if (!empty($document_name)) {
                $update_data['document'] = $document_name;
            }

            $purchase_order_ids = $transaction->purchase_order_ids ?? [];

            DB::beginTransaction();

            //update transaction
            $transaction->update($update_data);

            //Update transaction payment status
            $payment_status = $this->transactionUtil->updatePaymentStatus($transaction->id);
            $transaction->payment_status = $payment_status;

            $purchases = $request->input('purchases');
            $mtype = in_array('api',$request->route()->getAction('middleware'));
            $delete_purchase_lines = $this->productUtil->createOrUpdatePurchaseLines($transaction, $purchases, $currency_details, $enable_product_editing, $before_status,$mtype);

            //Update mapping of purchase & Sell.
            $this->transactionUtil->adjustMappingPurchaseSellAfterEditingPurchase($before_status, $transaction, $delete_purchase_lines);

            //Adjust stock over selling if found
            $this->productUtil->adjustStockOverSelling($transaction);

            $new_purchase_order_ids = $transaction->purchase_order_ids ?? [];
            $purchase_order_ids = array_merge($purchase_order_ids, $new_purchase_order_ids);
            if (!empty($purchase_order_ids)) {
                $this->transactionUtil->updatePurchaseOrderStatus($purchase_order_ids);
            }

            $this->transactionUtil->activityLog($transaction, 'API edited', $transaction_before);

            $response["success"] = true;
            $response["output"] = $transaction;
            $response["status"] = 200;
            $response["message"] = 'Updated  Purchase record successfully.';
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
