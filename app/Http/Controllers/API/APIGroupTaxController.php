<?php

namespace App\Http\Controllers\API;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

use App\Utils\TaxUtil;
use App\TaxRate;
use App\GroupSubTax;
use Auth;

class APIGroupTaxController extends Controller
{
    
    /**
     * All Utils instance.
     *
     */
    protected $taxUtil;

    /**
     * Constructor
     *
     * @param TaxUtil $taxUtil
     * @return void
     */
    public function __construct(TaxUtil $taxUtil)
    {
        $this->taxUtil = $taxUtil;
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
      $business_id = Auth::guard('api')->user()->business_id;

      $tax_rates = TaxRate::where('business_id', $business_id)
            ->where('is_tax_group', '1')
            ->with(['sub_taxes'])  
            ->Latest('id')->get();        
        $response["success"] = true;
        $response["output"] = $tax_rates;
        $response["status"] = 200;
        $response["message"] = 'Group TaxRate List';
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

      $tax_rates = TaxRate::where('business_id', $business_id)
            ->where('is_tax_group', '1')
            ->with(['sub_taxes'])  
            ->where('id',$id)->first();        
        $response["success"] = true;
        $response["output"] = $tax_rates;
        $response["status"] = 200;
        $response["message"] = 'Group TaxRate Detials';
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
                'taxes' => 'required'     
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
            $input['name'] = $request->name;
            $input['business_id'] = Auth::guard('api')->user()->business_id;
            $input['created_by'] = Auth::guard('api')->user()->id;
            $sub_tax_ids = $request->taxes;
            
            $sub_taxes = TaxRate::whereIn('id', [$sub_tax_ids])->get();
            $amount = 0;
            foreach ($sub_taxes as $sub_tax) {
                $amount += $sub_tax->amount ;
            }
            $input['amount'] = $amount;
            $input['is_tax_group'] = 1;
            
            $tax_rate = TaxRate::create($input);
            $tax_rate->sub_taxes()->sync($sub_tax_ids);


        $response["success"] = true;
        $response["output"] = $tax_rate;
        $response["status"] = 200;
        $response["message"] = 'Create TaxRate Group successfully.';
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
        'amount' => 'required',      
        'taxes' => 'required'        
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
        $business_id = Auth::guard('api')->user()->business_id;
        $sub_tax_ids = $request->input('taxes');

        $sub_taxes = TaxRate::whereIn('id', [$sub_tax_ids])->get();
        $amount = 0;
        foreach ($sub_taxes as $sub_tax) {
            $amount += $sub_tax->amount ;
        }
    
        $tax_rate = TaxRate::findOrFail($id);
        $tax_rate->name = $request->input('name');
        $tax_rate->amount = $amount;
        if(isset($request->status) && $request->status !='')
        $tax_rate->status =$request->status;        
        $tax_rate->save();
        $tax_rate->sub_taxes()->sync(explode(",",$sub_tax_ids));
        $response["success"] = true;
        $response["output"] = $tax_rate;
        $response["status"] = 200;
        $response["message"] = 'Update TaxRate Group successfully.';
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
  