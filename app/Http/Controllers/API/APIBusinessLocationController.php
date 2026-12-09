<?php

namespace App\Http\Controllers\API;
use Illuminate\Support\Facades\Validator;
use Illuminate\Routing\Controller;

use App\Account;
use App\BusinessLocation;
use App\InvoiceLayout;
use App\InvoiceScheme;
use Spatie\Permission\Models\Permission;
use App\SellingPriceGroup;
use App\Utils\ModuleUtil;
use App\Utils\Util;

use Datatables;
use DB;
use Illuminate\Http\Request;
use App\Exceptions\AdvanceBalanceNotAvailable;
use Auth;

class APIBusinessLocationController extends Controller
{
    protected $moduleUtil;
    protected $commonUtil;

    /**
     * Constructor
     *
     * @param ModuleUtil $moduleUtil
     * @return void
     */
    public function __construct(ModuleUtil $moduleUtil, Util $commonUtil)
    {
        $this->moduleUtil = $moduleUtil;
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
       
        $locations = BusinessLocation::where('business_locations.business_id', $business_id)
        ->leftjoin(
            'invoice_schemes as ic',
            'business_locations.invoice_scheme_id',
            '=',
            'ic.id'
        )
        ->leftjoin(
            'invoice_layouts as il',
            'business_locations.invoice_layout_id',
            '=',
            'il.id'
        )
        ->leftjoin(
            'invoice_layouts as sil',
            'business_locations.sale_invoice_layout_id',
            '=',
            'sil.id'
        )
        ->leftjoin(
            'selling_price_groups as spg',
            'business_locations.selling_price_group_id',
            '=',
            'spg.id'
        )
        ->select(['business_locations.name', 'location_id', 'landmark', 'city', 'zip_code', 'state',
            'country', 'business_locations.id', 'spg.name as price_group', 'ic.name as invoice_scheme', 'il.name as invoice_layout', 'sil.name as sale_invoice_layout', 'business_locations.is_active'])


          ->Latest('id')->get();
        $response["success"] = true;
        $response["output"] = $locations;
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
                     'name'=> 'required',
                     'city'=> 'required',
                     'zip_code'=> 'required',
                     'state'=> 'required',
                     'country'=> 'required',
                     'mobile'=> 'required',
                     'invoice_scheme_id'=> 'required',
                     'invoice_layout_id'=> 'required',
                     'sale_invoice_layout_id'=> 'required',
                     'default_payment_accounts'=> 'required'
                    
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
                $business_id = Auth::guard('api')->user()->business_id;
               //Check if subscribed or not, then check for location quota
            if (!$this->moduleUtil->isSubscribed($business_id)) {
                return $this->moduleUtil->expiredResponse();
            } elseif (!$this->moduleUtil->isQuotaAvailable('locations', $business_id)) {
                return $this->moduleUtil->quotaExpiredResponse('locations', $business_id);
            }

            $input = $request->only(['name', 'landmark', 'city', 'state', 'country', 'zip_code', 'invoice_scheme_id',
                'invoice_layout_id', 'mobile', 'alternate_number', 'email', 'website', 'custom_field1', 'custom_field2', 'custom_field3', 'custom_field4', 'location_id', 'selling_price_group_id', 'default_payment_accounts', 'featured_products', 'sale_invoice_layout_id']);

            $input['business_id'] = $business_id;

            $input['default_payment_accounts'] = !empty($input['default_payment_accounts']) ? json_encode($input['default_payment_accounts']) : null;

            //Update reference count
            
            $ref_count = $this->moduleUtil->setAndGetReferenceCount('business_location',null,'api');
            if (empty($input['location_id'])) {
                $input['location_id'] = $this->moduleUtil->generateReferenceNumber('business_location', $ref_count,$business_id,null,'api');
            }

            $location = BusinessLocation::create($input);

            //Create a new permission related to the created location
            Permission::create(['name' => 'location.' . $location->id ]);

          
            $response["success"] = true;
            $response["output"] = $location;
            $response["status"] = 200;
            $response["message"] =  __('business.business_location_added_success');
            $response["error"] = '';   
            DB::commit();
            return response()->json($response, $response["status"]);
        } catch (\Exception $e) {            
            $msg = $e->getMessage();
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());                
            DB::rollBack();
            $response["error"] =$msg;            
            return response()->json($response, $response["status"]);
        }       
        
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
       
    }

   
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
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
                     'name'=> 'required',
                     'city'=> 'required',
                     'zip_code'=> 'required',
                     'state'=> 'required',
                     'country'=> 'required',
                     'mobile'=> 'required',
                     'invoice_scheme_id'=> 'required',
                     'invoice_layout_id'=> 'required',
                     'sale_invoice_layout_id'=> 'required',
                     'default_payment_accounts'=> 'required'
                    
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
            $business_id = Auth::guard('api')->user()->business_id;
            //Check if subscribed or not, then check for location quota
            $input = $request->only(['name', 'landmark', 'city', 'state', 'country',
            'zip_code', 'invoice_scheme_id',
            'invoice_layout_id', 'mobile', 'alternate_number', 'email', 'website', 'custom_field1', 'custom_field2', 'custom_field3', 'custom_field4', 'location_id', 'selling_price_group_id', 'default_payment_accounts', 'featured_products', 'sale_invoice_layout_id']);
        
            
            $input['default_payment_accounts'] = !empty($input['default_payment_accounts']) ? json_encode($input['default_payment_accounts']) : null;

            $input['featured_products'] = !empty($input['featured_products']) ? json_encode($input['featured_products']) : null;

           BusinessLocation::where('business_id', $business_id)
                            ->where('id', $id)
                            ->update($input);
            $location= BusinessLocation::where('business_id', $business_id)
                            ->where('id', $id)->first();
            $response["success"] = true;
            $response["output"] = $location;
            $response["status"] = 200;
            $response["message"] =  __('business.business_location_updated_success');
            $response["error"] = '';   
            DB::commit();
            return response()->json($response, $response["status"]);
        } catch (\Exception $e) {            
            $msg = $e->getMessage();
            \Log::emergency("File:" . $e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());                
            DB::rollBack();
            $response["error"] =$msg;            
            return response()->json($response, $response["status"]);
        }       
       
    }

    
}
