<?php

namespace App\Http\Controllers\API;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

use App\AccountType;
use Auth;

class APIAccountTypeController extends Controller
{
  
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
        $userData = AccountType::where('business_id', $business_id)
          ->where('status', 'n')
          ->Latest('id')->get();
        $response["success"] = true;
        $response["output"] = $userData;
        $response["status"] = 200;
        $response["message"] = 'Account Type';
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
        'name' => 'required'        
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
        $at = new AccountType;
        $at->name =$request->name;
        $at->parent_account_type_id = (isset($request->parent_account_type_id))?$request->parent_account_type_id:null;
        $at->business_id =Auth::guard('api')->user()->business_id;
        $at->save();
        $response["success"] = true;
        $response["output"] = $at;
        $response["status"] = 200;
        $response["message"] = 'Create Account Type successfully.';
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
        try {
        $response = [
        "success" => false,
        "message" => "",
        "status" => 400,
        "output" => [],
        "error" => ""
      ];
      $validator = Validator::make($request->all(), [
        'name' => 'required'        
      ]);
      DB::beginTransaction();
        $at = AccountType::find($id);
        $at->name =$request->name;
        if((isset($request->parent_account_type_id))){
          $at->parent_account_type_id = (isset($request->parent_account_type_id))?$request->parent_account_type_id:null;
        }
        if(isset($request->status) && $request->status !='')
        $at->status =$request->status;
        $at->save();
        $response["success"] = true;
        $response["output"] = $at;
        $response["status"] = 200;
        $response["message"] = 'Update Account Type successfully.';
        $response["error"] = '';   
        DB::commit();
        return response()->json($response, $response["status"]);         
        } catch (\Throwable $th) {
            DB::rollBack();
            $response["error"] = $th->getMessage();            
            return response()->json($response, $response["status"]);
        }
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
  