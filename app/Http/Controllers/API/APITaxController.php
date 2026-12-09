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

class APITaxController extends Controller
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
                ->where('is_tax_group', '0')
                ->where('status', 'n')
                ->Latest('id')->get();
        $response["success"] = true;
        $response["output"] = $tax_rates;
        $response["status"] = 200;
        $response["message"] = 'TaxRate List';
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
                ->where('is_tax_group', '0')
                ->where('id',$id)->first();
        $response["success"] = true;
        $response["output"] = $tax_rates;
        $response["status"] = 200;
        $response["message"] = 'TaxRate Detials';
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
        'amount' => 'required'        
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
      $input = $request->only(['name', 'amount']);
      $input['business_id'] = Auth::guard('api')->user()->business_id;
      $input['created_by'] = Auth::guard('api')->user()->id;
      $input['amount'] = $this->taxUtil->num_uf($input['amount']);
      $input['for_tax_group'] = !empty($request->for_tax_group) ? 1 : 0;

      $tax_rate = TaxRate::create($input);
        $response["success"] = true;
        $response["output"] = $tax_rate;
        $response["status"] = 200;
        $response["message"] = 'Create TaxRate successfully.';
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
        'amount' => 'required'        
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
      $input = $request->only(['name', 'amount']);
      $business_id = Auth::guard('api')->user()->business_id;

      $tax_rate = TaxRate::where('business_id', $business_id)->findOrFail($id);
      $tax_rate->name = $input['name'];
      $tax_rate->amount = $this->taxUtil->num_uf($input['amount']);
      $tax_rate->for_tax_group = !empty($request->for_tax_group) ? 1 : 0;
      if(isset($request->status) && $request->status !='')
      $tax_rate->status =$request->status;
      $tax_rate->save();

      //update group tax amount
      $group_taxes = GroupSubTax::where('tax_id', $id)
                                  ->get();
                    
      foreach ($group_taxes as $group_tax) {
          $this->taxUtil->updateGroupTaxAmount($group_tax->group_tax_id);
      }
        $response["success"] = true;
        $response["output"] = $tax_rate;
        $response["status"] = 200;
        $response["message"] = 'Update TaxRate successfully.';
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
  