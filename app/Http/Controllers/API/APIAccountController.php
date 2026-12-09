<?php

namespace App\Http\Controllers\API;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use App\Utils\Util;
use App\Account;
use App\AccountTransaction;
use Auth;

class APIAccountController extends Controller
{
    protected $commonUtil;
    public function __construct(Util $commonUtil)
    {
        $this->commonUtil = $commonUtil;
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
      $userData = Account::where('business_id', $business_id)
      ->where('status', 'n')
      ->Latest('id')->get();
        $response["success"] = true;
        $response["output"] = $userData;
        $response["status"] = 200;
        $response["message"] = 'Account name';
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
        'name' => 'required',
        'account_number' => 'required',
        'opening_balance' => 'required|min:0' 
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
        $at = new Account;
        $at->name =$request->name;
        $at->account_number =$request->account_number;
        $at->account_details =($request->account_details)?$request->account_details:null;
        $at->account_type_id =$request->account_type_id;
        $at->note =$request->note;
        $at->business_id =Auth::guard('api')->user()->business_id;
        $at->save();
        $ob_transaction_data = [
            'amount' =>$this->commonUtil->num_uf($request->opening_balance),
            'account_id' => $at->id,
            'type' => 'credit',
            'sub_type' => 'opening_balance',
            'operation_date' => \Carbon::now(),
            'created_by' => Auth::guard('api')->user()->id
        ];

        AccountTransaction::createAccountTransaction($ob_transaction_data);
        $response["success"] = true;
        $response["output"] = $at;
        $response["status"] = 200;
        $response["message"] = 'Create Account successfully.';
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
        try{
            $response = [
            "success" => false,
            "message" => "",
            "status" => 400,
            "output" => [],
            "error" => ""
        ];
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'account_number' => 'required'       
        ]);
        DB::beginTransaction();
            $account = Account::findOrfail($id);
           
            if($account){
                if(isset($request->name) && $request->name !='')
                $account->name = $request->name;
                if(isset($request->account_number) && $request->account_number !='')
                $account->account_number =$request->account_number;
                if(isset($request->account_details) && $request->account_details !='')
                $account->account_details =$request->account_details;
                if(isset($request->account_type_id) && $request->account_type_id !='')
                $account->account_type_id =$request->account_type_id;
                if(isset($request->note) && $request->note !='')
                $account->note =$request->note;
                if(isset($request->status) && $request->status !='')
                $account->status =$request->status;
                $account->save();
                $response["output"] = $account;
                $response["success"] = true;
                $response["status"] = 200;
                $response["message"] = 'Update Account successfully.';
            }
            DB::commit();
            return response()->json($response, $response["status"]);         
        } catch (\Throwable $th) {
            DB::rollBack();
            $response["error"] = $th->getMessage();            
            return response()->json($response, $response["status"]);
        }
    }
    public function statusaccounts(Request $request)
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
        $at = Account::find($request->id);
        if(!$at){
            $response["error"] = 'Record not found';        
            return response()->json($response, $response["status"]);             
        }
        $at->status = $request->status;
        $at->save();
        $response["success"] = true;
        $response["output"] = $at;
        $response["status"] = 200;
        $response["message"] = 'Account Status Update successfully.';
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
  