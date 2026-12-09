<?php

namespace App\Http\Controllers\API;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

use App\ExpenseCategory;
use Auth;

class APIExpenseCategoryController extends Controller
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
        $expense_category = ExpenseCategory::where('business_id', $business_id)
        ->select(['name', 'code', 'id'])
          ->where('status', 'n')
          ->Latest('id')->get();
        $response["success"] = true;
        $response["output"] = $expense_category;
        $response["status"] = 200;
        $response["message"] = 'Expence Category Type';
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
        $expense_category = ExpenseCategory::where('business_id', $business_id)
        ->select(['name', 'code', 'id'])
           ->where('id',$id)->get();
        $response["success"] = true;
        $response["output"] = $expense_category;
        $response["status"] = 200;
        $response["message"] = 'Expence Category Type';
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
        'code' => 'required'        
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

          $ec = new ExpenseCategory;
          $ec->name =$request->name;
          $ec->code =$request->code;
          $ec->business_id =Auth::guard('api')->user()->business_id;
          $ec->save();

        $response["success"] = true;
        $response["output"] = $ec;
        $response["status"] = 200;
        $response["message"] = __("expense.added_success");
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
        'name' => 'required',      
        'code' => 'required'        
      ]);
      DB::beginTransaction();
        $at = ExpenseCategory::find($id);
        $at->name =$request->name;
        $at->code =$request->code;
        if(isset($request->status) && $request->status !='')
          $at->status =$request->status;
          $at->save();
        $response["success"] = true;
        $response["output"] = $at;
        $response["status"] = 200;
        $response["message"] = __("expense.updated_success");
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
  