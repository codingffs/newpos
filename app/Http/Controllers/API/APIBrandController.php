<?php

namespace App\Http\Controllers\API;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

use App\Brands;
use Auth;

class APIBrandController extends Controller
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
      $business_id = Auth::guard('api')->user()->business_id;

      $brand = Brands::where('business_id', $business_id)               
                  ->Latest('id')->get();
        $response["success"] = true;
        $response["output"] = $brand;
        $response["status"] = 200;
        $response["message"] = 'Brands List';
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
      $business_id = Auth::guard('api')->user()->business_id;

      $brand = Brands::where('business_id', $business_id)               
      ->where('id',$id)
      ->first();
        $response["success"] = true;
        $response["output"] = $brand;
        $response["status"] = 200;
        $response["message"] = 'Brands Details';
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
        'description' => 'required'        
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
        $at = new Brands;
        $at->name =$request->name;
        $at->description = (isset($request->description))?$request->description:null;
        $at->created_by =Auth::guard('api')->user()->id;
        $at->business_id =Auth::guard('api')->user()->business_id;
        $at->save();
        $response["success"] = true;
        $response["output"] = $at;
        $response["status"] = 200;
        $response["message"] = 'Create Brands successfully.';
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
        'description' => 'required'        
      ]);
      DB::beginTransaction();
        $at = Brands::find($id);
        if(!$at){
            $response["error"] = 'Record Not found'; 
            return response()->json($response, $response["status"]);     
        }
        if(isset($request->name) && $request->name)
        $at->name =$request->name;
        if(isset($request->description) && $request->description)
        $at->description = (isset($request->description))?$request->description:null;
        if(isset($request->status) && $request->status !='')
        $at->status =$request->status;
        $at->save();
        $response["success"] = true;
        $response["output"] = $at;
        $response["status"] = 200;
        $response["message"] = 'Update Brands successfully.';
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
  