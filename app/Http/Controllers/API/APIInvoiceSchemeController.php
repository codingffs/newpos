<?php

namespace App\Http\Controllers\API;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

use App\InvoiceScheme;
use App\InvoiceLayout;
use Auth;

class APIInvoiceSchemeController extends Controller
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
        $schemes = InvoiceScheme::where('business_id', $business_id)
            ->select(['id', 'name', 'scheme_type', 'prefix', 'start_number', 'invoice_count', 'total_digits', 'is_default'])
            ->where('status', 'n')
            ->Latest('id')->get();
        $response["success"] = true;
        $response["output"] = $schemes;
        $response["status"] = 200;
        $response["message"] = 'Invoice Schema List';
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
        'scheme_type' => 'required',
        'start_number' => 'required',
        'is_default' => 'required',
        'total_digits' => 'required'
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
        $is = new InvoiceScheme;
        $is->name = $request->name;
        $is->scheme_type = $request->scheme_type;
        $is->start_number = $request->start_number;
        $is->prefix = $request->prefix;
        $is->is_default = $request->is_default;
        $is->total_digits = $request->total_digits;
        $is->invoice_count = 0;
        $is->business_id =Auth::guard('api')->user()->business_id;
        $is->save();
        $response["success"] = true;
        $response["output"] = $is;
        $response["status"] = 200;
        $response["message"] = 'Create Invoice schema successfully.';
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
        'scheme_type' => 'required',
        'start_number' => 'required',
        'is_default' => 'required',
        'total_digits' => 'required'   
      ]);
      DB::beginTransaction();
        $is = InvoiceScheme::find($id);
        $is->name = $request->name;
        $is->scheme_type = $request->scheme_type;
        $is->start_number = $request->start_number;
        if(isset($request->prefix) && $request->prefix !='')
        $is->prefix = $request->prefix;
        $is->is_default = $request->is_default;
        $is->total_digits = $request->total_digits;
        if(isset($request->status) && $request->status !='')
        $is->status =$request->status;
        $is->save();
        $response["success"] = true;
        $response["output"] = $is;
        $response["status"] = 200;
        $response["message"] = 'Update Invoice schema successfully.';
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
  