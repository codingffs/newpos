<?php

namespace App\Http\Controllers\API;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use App\Utils\ModuleUtil;

use App\Utils\ProductUtil;
use App\Utils\TransactionUtil;
use App\BusinessLocation;

use App\PurchaseLine;
use App\Transaction;
use App\TransactionSellLinesPurchaseLines;
use Auth;

class APIStockTransferController extends Controller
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
    public function __construct(ProductUtil $productUtil, TransactionUtil $transactionUtil, ModuleUtil $moduleUtil)
    {
        $this->productUtil = $productUtil;
        $this->transactionUtil = $transactionUtil;
        $this->moduleUtil = $moduleUtil;
        $this->status_colors = [
            'in_transit' => 'bg-yellow',
            'completed' => 'bg-green',
            'pending' => 'bg-red',
        ];
    }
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
        $edit_days = Auth::guard('api')->user()->business->transaction_edit_days;

        $stock_transfers = Transaction::join(
          'business_locations AS l1',
          'transactions.location_id',
          '=',
          'l1.id'
      )
              ->join('transactions as t2', 't2.transfer_parent_id', '=', 'transactions.id')
              ->join(
                  'business_locations AS l2',
                  't2.location_id',
                  '=',
                  'l2.id'
              )
              ->where('transactions.business_id', $business_id)
              ->where('transactions.type', 'sell_transfer')
              ->select(
                  'transactions.id',
                  'transactions.transaction_date',
                  'transactions.ref_no',
                  'l1.name as location_from',
                  'l2.name as location_to',
                  'transactions.final_total',
                  'transactions.shipping_charges',
                  'transactions.additional_notes',
                  'transactions.id as DT_RowId',
                  'transactions.status'
            )
          ->Latest('id')->get();
        $response["success"] = true;
        $response["output"] = $stock_transfers;
        $response["status"] = 200;
        $response["message"] = 'Account Type';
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
        $edit_days = Auth::guard('api')->user()->business->transaction_edit_days;

       
      $sell_transfer = Transaction::where('business_id', $business_id)
      ->where('type', 'sell_transfer')
      ->findOrFail($id);
        $response["success"] = true;
        $response["output"] = $sell_transfer;
        $response["status"] = 200;
        $response["message"] = 'Stock Transfer Details';
        $response["error"] = '';            
        return response()->json($response, $response["status"]);
    }
    public function store(Request $request)
    {
      try {
              $response = [
              "success" => false,
              "message" => "",
              "status" => 400,
              "output" => [],
              "error" => ""
            ];
                $validator = Validator::make($request->all(), [
                  'location_id'=> 'required',
                  'ref_no'=> 'required',
                  'transaction_date'=> 'required',
                  'additional_notes'=> 'required',
                  'shipping_charges'=> 'required',
                  'final_total'=> 'required'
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
    
                DB::beginTransaction();
                        
                $input_data = $request->only([ 'location_id', 'ref_no', 'transaction_date', 'additional_notes', 'shipping_charges', 'final_total']);
                $status = $request->input('status');
                $user_id = Auth::guard('api')->user()->id;
                $business_id= Auth::guard('api')->user()->business_id;
                $input_data['final_total'] = $this->productUtil->num_uf($input_data['final_total']);
                $input_data['total_before_tax'] = $input_data['final_total'];

                $input_data['type'] = 'sell_transfer';
                $input_data['business_id'] = $business_id;
                $input_data['created_by'] = $user_id;
                $input_data['transaction_date'] = $this->productUtil->uf_date($input_data['transaction_date'], true,'api');
                $input_data['shipping_charges'] = $this->productUtil->num_uf($input_data['shipping_charges']);
                $input_data['payment_status'] = 'paid';
                $input_data['status'] = $status == 'completed' ? 'final' : $status;

        //Update reference count
        $ref_count = $this->productUtil->setAndGetReferenceCount('stock_transfer',null,'api');
        //Generate reference number
        if (empty($input_data['ref_no'])) {
            $input_data['ref_no'] = $this->productUtil->generateReferenceNumber('stock_transfer', $ref_count);
        }

        $products = $request->input('products');
        $sell_lines = [];
        $purchase_lines = [];

        if (!empty($products)) {
            foreach ($products as $product) {
                $sell_line_arr = [
                            'product_id' => $product['product_id'],
                            'variation_id' => $product['variation_id'],
                            'quantity' => $this->productUtil->num_uf($product['quantity']),
                            'item_tax' => 0,
                            'tax_id' => null];

                $purchase_line_arr = $sell_line_arr;
                $sell_line_arr['unit_price'] = $this->productUtil->num_uf($product['unit_price']);
                $sell_line_arr['unit_price_inc_tax'] = $sell_line_arr['unit_price'];

                $purchase_line_arr['purchase_price'] = $sell_line_arr['unit_price'];
                $purchase_line_arr['purchase_price_inc_tax'] = $sell_line_arr['unit_price'];

                if (!empty($product['lot_no_line_id'])) {
                    //Add lot_no_line_id to sell line
                    $sell_line_arr['lot_no_line_id'] = $product['lot_no_line_id'];

                    //Copy lot number and expiry date to purchase line
                    $lot_details = PurchaseLine::find($product['lot_no_line_id']);
                    $purchase_line_arr['lot_number'] = $lot_details->lot_number;
                    $purchase_line_arr['mfg_date'] = $lot_details->mfg_date;
                    $purchase_line_arr['exp_date'] = $lot_details->exp_date;
                }

                $sell_lines[] = $sell_line_arr;
                $purchase_lines[] = $purchase_line_arr;
            }
        }

        //Create Sell Transfer transaction
        $sell_transfer = Transaction::create($input_data);

        //Create Purchase Transfer at transfer location
        $input_data['type'] = 'purchase_transfer';
        $input_data['location_id'] = $request->input('transfer_location_id');
        $input_data['transfer_parent_id'] = $sell_transfer->id;
        $input_data['status'] = $status == 'completed' ? 'received' : $status;

        $purchase_transfer = Transaction::create($input_data);

        //Sell Product from first location
        if (!empty($sell_lines)) {
            $this->transactionUtil->createOrUpdateSellLines($sell_transfer, $sell_lines, $input_data['location_id']);
        }

        //Purchase product in second location
        if (!empty($purchase_lines)) {
            $purchase_transfer->purchase_lines()->createMany($purchase_lines);
        }

        //Decrease product stock from sell location
        //And increase product stock at purchase location
        if ($status == 'completed') {
            foreach ($products as $product) {
                if ($product['enable_stock']) {
                    $this->productUtil->decreaseProductQuantity(
                        $product['product_id'],
                        $product['variation_id'],
                        $sell_transfer->location_id,
                        $this->productUtil->num_uf($product['quantity'])
                    );

                    $this->productUtil->updateProductQuantity(
                        $purchase_transfer->location_id,
                        $product['product_id'],
                        $product['variation_id'],
                        $product['quantity']
                    );
                }
            }

            //Adjust stock over selling if found
            $this->productUtil->adjustStockOverSelling($purchase_transfer);

            //Map sell lines with purchase lines
            $business = ['id' => $business_id,
                        'accounting_method' => Auth::guard('api')->user()->business->accounting_method,
                        'location_id' => $sell_transfer->location_id
                    ];
            $this->transactionUtil->mapPurchaseSell($business, $sell_transfer->sell_lines, 'purchase');
        }

        $this->transactionUtil->activityLog($sell_transfer, 'added');

        $response["success"] = true;
        $response["output"] = $purchase_transfer;
        $response["status"] = 200;
        $response["message"] = __('lang_v1.stock_transfer_added_successfully');
        $response["error"] = '';   
        DB::commit();
        return response()->json($response, $response["status"]);         
        } catch (\Throwable $th) {
            DB::rollBack();
            $response["error"] = $th->getMessage();            
            return response()->json($response, $response["status"]);
        }
    }
    public function update(Request $request,$id)
    {  
      // try {
        $response = [
        "success" => false,
        "message" => "",
        "status" => 400,
        "output" => [],
        "error" => ""
      ];
      $validator = Validator::make($request->all(), [
        'location_id'=> 'required',
        'ref_no'=> 'required',
        'transaction_date'=> 'required',
        'additional_notes'=> 'required',
        'shipping_charges'=> 'required',
        'final_total'=> 'required'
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
      DB::beginTransaction();
      $business_id =Auth::guard('api')->user()->business_id;

      $sell_transfer = Transaction::where('business_id', $business_id)
      ->where('type', 'sell_transfer')
      ->findOrFail($id);

        $sell_transfer_before = $sell_transfer->replicate();

        $purchase_transfer = Transaction::where('business_id', 
              $business_id)
              ->where('transfer_parent_id', $id)
              ->where('type', 'purchase_transfer')
              ->with(['purchase_lines'])
              ->first();

        $status = $request->input('status');

        DB::beginTransaction();

        $input_data = $request->only(['transaction_date', 'additional_notes', 'shipping_charges', 'final_total']);
        $status = $request->input('status');

        $input_data['final_total'] = $this->productUtil->num_uf($input_data['final_total']);
        $input_data['total_before_tax'] = $input_data['final_total'];

        $input_data['transaction_date'] = $this->productUtil->uf_date($input_data['transaction_date'], true,'api');
        $input_data['shipping_charges'] = $this->productUtil->num_uf($input_data['shipping_charges']);
        $input_data['status'] = $status == 'completed' ? 'final' : $status;

        $products = $request->input('products');
        $sell_lines = [];
        $purchase_lines = [];
        $edited_purchase_lines = [];
        if (!empty($products)) {
          foreach ($products as $product) {
              $sell_line_arr = [
                          'product_id' => $product['product_id'],
                          'variation_id' => $product['variation_id'],
                          'quantity' => $this->productUtil->num_uf($product['quantity']),
                          'item_tax' => 0,
                          'tax_id' => null];

              $purchase_line_arr = $sell_line_arr;
              $sell_line_arr['unit_price'] = $this->productUtil->num_uf($product['unit_price']);
              $sell_line_arr['unit_price_inc_tax'] = $sell_line_arr['unit_price'];

              $purchase_line_arr['purchase_price'] = $sell_line_arr['unit_price'];
              $purchase_line_arr['purchase_price_inc_tax'] = $sell_line_arr['unit_price'];
              if (isset($product['transaction_sell_lines_id'])) {
                  $sell_line_arr['transaction_sell_lines_id'] = $product['transaction_sell_lines_id'];
              }

              if (!empty($product['lot_no_line_id'])) {
                  //Add lot_no_line_id to sell line
                  $sell_line_arr['lot_no_line_id'] = $product['lot_no_line_id'];

                  //Copy lot number and expiry date to purchase line
                  $lot_details = PurchaseLine::find($product['lot_no_line_id']);
                  $purchase_line_arr['lot_number'] = $lot_details->lot_number;
                  $purchase_line_arr['mfg_date'] = $lot_details->mfg_date;
                  $purchase_line_arr['exp_date'] = $lot_details->exp_date;
              }

              $sell_lines[] = $sell_line_arr;

              $purchase_line = [];
              //check if purchase_line for the variation exists else create new 
              foreach ($purchase_transfer->purchase_lines as $pl) {
                  if ($pl->variation_id == $purchase_line_arr['variation_id']) {
                      $pl->update($purchase_line_arr);
                      $edited_purchase_lines[] = $pl->id;
                      $purchase_line = $pl;
                      break;
                  }
              }
              if (empty($purchase_line)) {
                  $purchase_line = new PurchaseLine($purchase_line_arr);
              }

              $purchase_lines[] = $purchase_line;
          }
        }

        //Create Sell Transfer transaction
        $sell_transfer->update($input_data);
        $sell_transfer->save();

        //Create Purchase Transfer at transfer location
        $input_data['status'] = $status == 'completed' ? 'received' : $status;

        $purchase_transfer->update($input_data);
        $purchase_transfer->save();

        //Sell Product from first location
        if (!empty($sell_lines)) {
          $this->transactionUtil->createOrUpdateSellLines($sell_transfer, $sell_lines, $sell_transfer->location_id, false, 'draft');
        }

        //Purchase product in second location
        if (!empty($purchase_lines)) {
          if (!empty($edited_purchase_lines)) {
              PurchaseLine::where('transaction_id', $purchase_transfer->id)
              ->whereNotIn('id', $edited_purchase_lines)
              ->delete();
          }
          $purchase_transfer->purchase_lines()->saveMany($purchase_lines);
        }

        //Decrease product stock from sell location
        //And increase product stock at purchase location
        if ($status == 'completed') {
          foreach ($products as $product) {
              if ($product['enable_stock']) {
                  $this->productUtil->decreaseProductQuantity(
                      $product['product_id'],
                      $product['variation_id'],
                      $sell_transfer->location_id,
                      $this->productUtil->num_uf($product['quantity'])
                  );

                  $this->productUtil->updateProductQuantity(
                      $purchase_transfer->location_id,
                      $product['product_id'],
                      $product['variation_id'],
                      $product['quantity']
                  );
              }
          }

          //Adjust stock over selling if found
          $this->productUtil->adjustStockOverSelling($purchase_transfer);

          //Map sell lines with purchase lines
          $business = ['id' => $business_id,
                      'accounting_method' => Auth::guard('api')->user()->business->accounting_method,
                      'location_id' => $sell_transfer->location_id
                  ];
          $this->transactionUtil->mapPurchaseSell($business, $sell_transfer->sell_lines, 'purchase');
        }

        $this->transactionUtil->activityLog($sell_transfer, 'edited', $sell_transfer_before);

        $output = ['success' => 1,
                      'msg' => __('lang_v1.updated_succesfully')
                  ];

        $response["success"] = true;
        $response["output"] = $purchase_transfer;
        $response["status"] = 200;
        $response["message"] = __('lang_v1.updated_succesfully');
        $response["error"] = '';   
        DB::commit();
        return response()->json($response, $response["status"]);         
        // } catch (\Throwable $th) {
        //     DB::rollBack();
        //     $response["error"] = $th->getMessage();            
        //     return response()->json($response, $response["status"]);
        // }
    }
    public function statusaccounttypes(Request $request)
    {  
        try {
        $response = [
        "success" => false,
        "message" => "",
        "status" => 400,
        "output" => [],
        "error" => ""
      ];
      $validator = Validator::make($request->all(), [
        'status' => 'required|max:1'        
      ]);
      DB::beginTransaction();
        $at = AccountType::find($request->id);
        if(!$at){
            $response["error"] = 'Record not found';        
            return response()->json($response, $response["status"]);             
        }
        $at->status = $request->status;
        $at->save();
        $response["success"] = true;
        $response["output"] = $at;
        $response["status"] = 200;
        $response["message"] = 'Account Type Status Update successfully.';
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
  