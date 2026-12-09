<?php

namespace App\Http\Controllers\API;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

use App\Unit;
use Auth;

class APIUnitController extends Controller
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

      $unit = Unit::where('business_id', $business_id)
                  ->with(['base_unit'])
                  ->Latest('id')->get();
        $response["success"] = true;
        $response["output"] = $unit;
        $response["status"] = 200;
        $response["message"] = 'Unit List';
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
        'actual_name' => 'required',
        'short_name' => 'required'        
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
      $input = $request->only(['actual_name', 'short_name', 'allow_decimal']);
            $input['actual_name'] =     isset($request->actual_name)?$request->actual_name:null;
            $input['short_name'] =  isset($request->short_name)?$request->short_name:null;
            $input['allow_decimal'] =   isset($request->allow_decimal)?$request->allow_decimal:0;
            $input['business_id'] = Auth::guard('api')->user()->business_id;
            $input['created_by'] = Auth::guard('api')->user()->id;

            if ($request->has('define_base_unit')) {
                if (!empty($request->input('base_unit_id')) && !empty($request->input('base_unit_multiplier'))) {
                    $base_unit_multiplier = $this->commonUtil->num_uf($request->input('base_unit_multiplier'));
                    if ($base_unit_multiplier != 0) {
                        $input['base_unit_id'] = $request->input('base_unit_id');
                        $input['base_unit_multiplier'] = $base_unit_multiplier;
                    }
                }
            }

            $unit = Unit::create($input);


        $response["success"] = true;
        $response["output"] = $unit;
        $response["status"] = 200;
        $response["message"] = 'Create Unit successfully.';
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
        'actual_name' => 'required', 
        'short_name' => 'required'        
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
        $at = Unit::find($id);
        if(!$at){
            $response["error"] = 'Record Not found'; 
            return response()->json($response, $response["status"]);     
        }
        if(isset($request->actual_name) && $request->actual_name)
        $at->actual_name =$request->actual_name;
        if(isset($request->short_name) && $request->short_name)
        $at->short_name = (isset($request->short_name))?$request->short_name:null;
        if(isset($request->allow_decimal) && $request->allow_decimal)
        $at->allow_decimal = (isset($request->allow_decimal))?$request->allow_decimal:null;
        if(isset($request->status) && $request->status !='')
        $at->status =$request->status;
        $at->save();
        $response["success"] = true;
        $response["output"] = $at;
        $response["status"] = 200;
        $response["message"] = 'Update Unit successfully.';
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
  