<?php

namespace App\Http\Controllers\API;
use Illuminate\Support\Facades\Validator;
use Illuminate\Routing\Controller;

use App\BusinessLocation;
use App\Transaction;
use App\Contact;
use App\User;
use App\Utils\BusinessUtil;
use App\Utils\ContactUtil;

use App\Utils\ModuleUtil;
use App\Utils\ProductUtil;
use App\Utils\TransactionUtil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use App\TransactionSellLine;
use App\Events\TransactionPaymentDeleted;
use Spatie\Activitylog\Models\Activity;
use Auth;

class APISellReturnController extends Controller
{
    /**
     * All Utils instance.
     *
     */
    protected $productUtil;
    protected $transactionUtil;
    protected $contactUtil;
    protected $businessUtil;
    protected $moduleUtil;

    /**
     * Constructor
     *
     * @param ProductUtils $product
     * @return void
     */
    public function __construct(ProductUtil $productUtil, TransactionUtil $transactionUtil, ContactUtil $contactUtil, BusinessUtil $businessUtil, ModuleUtil $moduleUtil)
    {
        $this->productUtil = $productUtil;
        $this->transactionUtil = $transactionUtil;
        $this->contactUtil = $contactUtil;
        $this->businessUtil = $businessUtil;
        $this->moduleUtil = $moduleUtil;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $response = [
            "success" => false,
            "message" => "",
            "status" => 400,
            "output" => [],
            "error" => ""
          ];
        $business_id =Auth::guard('api')->user()->business_id;        
            $sells = Transaction::leftJoin('contacts', 'transactions.contact_id', '=', 'contacts.id')
                    ->join(
                        'business_locations AS bl',
                        'transactions.location_id',
                        '=',
                        'bl.id'
                    )
                    ->join(
                        'transactions as T1',
                        'transactions.return_parent_id',
                        '=',
                        'T1.id'
                    )
                    ->leftJoin(
                        'transaction_payments AS TP',
                        'transactions.id',
                        '=',
                        'TP.transaction_id'
                    )
                    ->where('transactions.business_id', $business_id)
                    ->where('transactions.type', 'sell_return')
                    ->where('transactions.status', 'final')
                    ->select(
                        'transactions.id',
                        'transactions.transaction_date',
                        'transactions.invoice_no',
                        'contacts.name',
                        'transactions.final_total',
                        'transactions.payment_status',
                        'bl.name as business_location',
                        'T1.invoice_no as parent_sale',
                        'T1.id as parent_sale_id',
                        DB::raw('SUM(TP.amount) as amount_paid')
                    )

            // $permitted_locations = Auth::guard('api')->user()->permitted_locations();
            // if ($permitted_locations != 'all') {
            //     $sells->whereIn('transactions.location_id', $permitted_locations);
            // }

            // //Add condition for created_by,used in sales representative sales report
            // if (request()->has('created_by')) {
            //     $created_by = request()->get('created_by');
            //     if (!empty($created_by)) {
            //         $sells->where('transactions.created_by', $created_by);
            //     }
            // }

            // //Add condition for location,used in sales representative expense report
            // if (request()->has('location_id')) {
            //     $location_id = request()->get('location_id');
            //     if (!empty($location_id)) {
            //         $sells->where('transactions.location_id', $location_id);
            //     }
            // }

            // if (!empty(request()->customer_id)) {
            //     $customer_id = request()->customer_id;
            //     $sells->where('contacts.id', $customer_id);
            // }
            // if (!empty(request()->start_date) && !empty(request()->end_date)) {
            //     $start = request()->start_date;
            //     $end =  request()->end_date;
            //     $sells->whereDate('transactions.transaction_date', '>=', $start)
            //             ->whereDate('transactions.transaction_date', '<=', $end);
            // }

            // $sells->groupBy('transactions.id')            
            ->Latest('id')->get();
            $response["success"] = true;
            $response["output"] = $sells;
            $response["status"] = 200;
            $response["message"] = 'Sale Return List';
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
        
        $sells = Transaction::leftJoin('contacts', 'transactions.contact_id', '=', 'contacts.id')
                    ->join(
                        'business_locations AS bl',
                        'transactions.location_id',
                        '=',
                        'bl.id'
                    )
                    ->join(
                        'transactions as T1',
                        'transactions.return_parent_id',
                        '=',
                        'T1.id'
                    )
                    ->leftJoin(
                        'transaction_payments AS TP',
                        'transactions.id',
                        '=',
                        'TP.transaction_id'
                    )
                    ->where('transactions.business_id', $business_id)
                    ->where('transactions.type', 'sell_return')
                    ->where('transactions.status', 'final')
                    ->select(
                        'transactions.id',
                        'transactions.transaction_date',
                        'transactions.invoice_no',
                        'contacts.name',
                        'transactions.final_total',
                        'transactions.payment_status',
                        'bl.name as business_location',
                        'T1.invoice_no as parent_sale',
                        'T1.id as parent_sale_id',
                        DB::raw('SUM(TP.amount) as amount_paid')
                    )
         
            ->where('transactions.id',$id)->first();
        $response["success"] = true;
        $response["output"] = $sells;
        $response["status"] = 200;
        $response["message"] = 'Sells Return Details';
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
        try {    
            $response = [
                "success" => false,
                "message" => "",
                "status" => 400,
                "output" => [],
                "error" => ""
              ];
              $validator = Validator::make($request->all(), [
                    'transaction_id' => 'required',
                    'invoice_no' => 'required',
                    'transaction_date' => 'required',
                    'products' => 'required',
                    'discount_type' => 'required',
                    'discount_amount' => 'required'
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
            $input = $request->all();
            if (!empty($input['products'])) {
                $business_id =  Auth::guard('api')->user()->business_id;

                //Check if subscribed or not
                if (!$this->moduleUtil->isSubscribed($business_id)) {
                    return $this->moduleUtil->expiredResponse(action('SellReturnController@index'));
                }
        
                $user_id = Auth::guard('api')->user()->id;

                DB::beginTransaction();
             
                $sell_return =  $this->transactionUtil->addSellReturn($input, $business_id, $user_id,true,'api');
               
                $receipt = $this->receiptContent($business_id, $sell_return->location_id, $sell_return->id);
                
                $response["success"] = true;
                $response["output"] = $sell_return;
                $response["status"] = 200;
                $response["message"] = 'Create Sell Return successfully.';
                $response["error"] = '';   
                DB::commit();
                return response()->json($response, $response["status"]);
            }
        } catch (\Exception $e) {            
            if (get_class($e) == \App\Exceptions\PurchaseSellMismatch::class) {
            } else {
                \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
                $msg = __('messages.something_went_wrong');
            }
            $msg = $e->getMessage();
            DB::rollBack();
            $response["error"] =$msg;            
            return response()->json($response, $response["status"]);
        }       
    }

    
}
