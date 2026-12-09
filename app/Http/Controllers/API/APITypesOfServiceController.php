<?php

namespace App\Http\Controllers\API;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use App\Utils\Util;

use App\TypesOfService;
use App\InvoiceLayout;
use Auth;

class APITypesOfServiceController extends Controller
{
  /**
     * All Utils instance.
     *
     */
    protected $commonUtil;

    /**
     * Constructor
     *
     * @param TaxUtil $taxUtil
     * @return void
     */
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
        $tax_rates = TypesOfService::where('business_id', $business_id)
            ->where('status', 'n')
            ->Latest('id')->get();
        $response["success"] = true;
        $response["output"] = $tax_rates;
        $response["status"] = 200;
        $response["message"] = 'Types of service List';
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
        'description' => 'required',
        'packing_charge' => 'required',
        'packing_charge_type' => 'required'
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
    $arrayName = array(1 => 0);
      DB::beginTransaction();
        $is = new TypesOfService;
        $is->name = $request->name;
        $is->description = $request->description;
        $is->location_price_group = json_encode($arrayName);
        $is->packing_charge = $request->packing_charge;
        $is->packing_charge_type = $request->packing_charge_type;
        $is->business_id =Auth::guard('api')->user()->business_id;
        $is->save();
        $response["success"] = true;
        $response["output"] = $is;
        $response["status"] = 200;
        $response["message"] = 'Create Types of service successfully.';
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
        'description' => 'required',
        'packing_charge' => 'required',
        'packing_charge_type' => 'required' 
      ]);
      DB::beginTransaction();
        $is = TypesOfService::find($id);
        $is->name = $request->name;
        $is->description = $request->description;
        $is->packing_charge = $request->packing_charge;
        $is->packing_charge_type = $request->packing_charge_type;
        if(isset($request->status) && $request->status !='')
        $is->status =$request->status;
        $is->save();
        $response["success"] = true;
        $response["output"] = $is;
        $response["status"] = 200;
        $response["message"] = 'Update Types of service successfully.';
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
  