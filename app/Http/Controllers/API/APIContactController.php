<?php

namespace App\Http\Controllers\API;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use App\Utils\ContactUtil;
use App\Utils\ModuleUtil;
use App\Utils\NotificationUtil;
use App\Utils\TransactionUtil;
use App\Utils\Util;
use App\Contact;
use Auth;

class APIContactController extends Controller
{
    protected $commonUtil;
    protected $contactUtil;
    protected $transactionUtil;
    protected $moduleUtil;
    protected $notificationUtil;
    public function __construct(
        Util $commonUtil,
        ModuleUtil $moduleUtil,
        TransactionUtil $transactionUtil,
        NotificationUtil $notificationUtil,
        ContactUtil $contactUtil
    ) {
        $this->commonUtil = $commonUtil;
        $this->contactUtil = $contactUtil;
        $this->moduleUtil = $moduleUtil;
        $this->transactionUtil = $transactionUtil;
        $this->notificationUtil = $notificationUtil;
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
        $userData =  Contact::where('business_id', $business_id)->Latest('id')->get();
        $response["success"] = true;
        $response["output"] = $userData;
        $response["status"] = 200;
        $response["message"] = 'contact name';
        $response["error"] = '';            
        return response()->json($response, $response["status"]);
    }
    public function contactsindex($type)
    {  
        $response = [
        "success" => false,
        "message" => "",
        "status" => 400,
        "output" => [],
        "error" => ""
      ];
        $business_id = Auth::guard('api')->user()->business_id;

        $contact = $this->contactUtil->getContactQuery($business_id, $type)->latest('contacts.id')->paginate(10);
        $response["success"] = true;
        $response["output"] = $contact;
        $response["status"] = 200;
        $response["message"] = $type.' Listing';
        $response["error"] = '';            
        return response()->json($response, $response["status"]);
    }
    
    public function contactsDetails($type,$id)
    {  
        $response = [
        "success" => false,
        "message" => "",
        "status" => 400,
        "output" => [],
        "error" => ""
      ];
        $business_id = Auth::guard('api')->user()->business_id;

        $contact = $this->contactUtil->getContactQuery($business_id, $type)->latest('contacts.id')->first();
        $response["success"] = true;
        $response["output"] = $contact;
        $response["status"] = 200;
        $response["message"] = $type.' Details';
        $response["error"] = '';            
        return response()->json($response, $response["status"]);
    }

   
    
    public function contactsstore(Request $request,$type)
    {  
        try {
            $response = [
            "success" => false,
            "message" => "",
            "status" => 400,
            "output" => [],
            "error" => ""
        ];
        if($request->contact_type_radio == 'business'){
            $validator = Validator::make($request->all(), [
                'contact_type_radio' => 'required',
                'supplier_business_name' => 'required',
                'mobile' => 'required|min:10',
                'email' => 'required|email|unique:contacts', 
                'contact_id' => 'required|unique:contacts' 
            ]);
            
        }else{
            $validator = Validator::make($request->all(), [
                'contact_type_radio' => 'required',
                'first_name' =>'required',
                'middle_name' =>'required',
                'last_name' =>'required',
                'mobile' => 'required|min:10',
                'email' => 'required|email|unique:contacts', 
                'contact_id' => 'required|unique:contacts' 
            ]);
            
        }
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
            $input['type'] = $type;
            $input['supplier_business_name'] = (isset($request->supplier_business_name))?$request->supplier_business_name:null;
            $input['prefix'] = (isset($request->prefix))?$request->prefix:null;
            $input['first_name'] = (isset($request->first_name))?$request->first_name:null;
            $input['middle_name'] = (isset($request->middle_name))?$request->middle_name:null;
            $input['last_name'] = (isset($request->last_name))?$request->last_name:null;
            $input['tax_number'] = (isset($request->tax_number))?$request->tax_number:null;
            $input['credit_limit'] = (isset($request->credit_limit))?$request->credit_limit:null;
            $input['pay_term_number'] = (isset($request->pay_term_number))?$request->pay_term_number:0;
            $input['pay_term_type'] = (isset($request->pay_term_type))?$request->pay_term_type:null;
            $input['mobile'] = (isset($request->mobile))?$request->mobile:null;
            $input['landline'] = (isset($request->landline))?$request->landline:null;
            $input['alternate_number'] = (isset($request->alternate_number))?$request->alternate_number:null;
            $input['city'] = (isset($request->city))?$request->city:null;
            $input['state'] = (isset($request->state))?$request->state:null;
            $input['country'] = (isset($request->country))?$request->country:null;
            $input['address_line_1'] = (isset($request->address_line_1))?$request->address_line_1:null;
            $input['address_line_2'] = (isset($request->address_line_2))?$request->address_line_2:null;
            $input['customer_group_id'] = (isset($request->customer_group_id))?$request->customer_group_id:0;
            $input['zip_code'] = (isset($request->zip_code))?$request->zip_code:null;
            $input['contact_id'] = (isset($request->contact_id))?$request->contact_id:null;
            $input['custom_field1'] = (isset($request->custom_field1))?$request->custom_field1:null;
            $input['custom_field2'] = (isset($request->custom_field2))?$request->custom_field2:null;
            $input['custom_field3'] = (isset($request->custom_field3))?$request->custom_field3:null;
            $input['custom_field4'] = (isset($request->custom_field4))?$request->custom_field4:null;
            $input['custom_field5'] = (isset($request->custom_field5))?$request->custom_field5:null;
            $input['custom_field6'] = (isset($request->custom_field6))?$request->custom_field6:null;
            $input['custom_field7'] = (isset($request->custom_field7))?$request->custom_field7:null;
            $input['custom_field8'] = (isset($request->custom_field8))?$request->custom_field8:null;
            $input['custom_field9'] = (isset($request->custom_field9))?$request->custom_field9:null;
            $input['custom_field10'] = (isset($request->custom_field10))?$request->custom_field10:null;
            $input['email'] = (isset($request->email))?$request->email:null;
            $input['shipping_address'] = (isset($request->shipping_address))?$request->shipping_address:null;
            $input['position'] = (isset($request->position))?$request->position:null;
            $input['dob'] = (isset($request->dob))?$request->dob:null;
            $input['shipping_custom_field_details'] = (isset($request->shipping_custom_field_details))?$request->shipping_custom_field_details:null;
           $input['name'] = implode(' ', [isset($input['prefix'])?$input['prefix']:'', isset($input['first_name'])?$input['first_name']:'', isset($input['middle_name'])?$input['middle_name']:'', isset($input['last_name'])?$input['last_name']:'']);

            if (!empty($request->input('is_export'))) {
                $input['is_export'] = true;
                $input['export_custom_field_1'] = $request->input('export_custom_field_1');
                $input['export_custom_field_2'] = $request->input('export_custom_field_2');
                $input['export_custom_field_3'] = $request->input('export_custom_field_3');
                $input['export_custom_field_4'] = $request->input('export_custom_field_4');
                $input['export_custom_field_5'] = $request->input('export_custom_field_5');
                $input['export_custom_field_6'] = $request->input('export_custom_field_6');
            }

            if (!empty($input['dob'])) {
                $input['dob'] = $this->commonUtil->uf_date($input['dob']);
            }
            $input['business_id'] = Auth::guard('api')->user()->business_id;
            $input['created_by'] = Auth::guard('api')->user()->id;

            $input['credit_limit'] = $request->input('credit_limit') != '' ? $this->commonUtil->num_uf($request->input('credit_limit')) : null;
            $input['opening_balance'] = $this->commonUtil->num_uf(($request->input('opening_balance')?$request->input('opening_balance'):0));
            
            $output = $this->contactUtil->createNewContact($input);

            $this->moduleUtil->getModuleData('after_contact_saved', ['contact' => $output['data'], 'input' => $request->input()]);

            $this->contactUtil->activityLog($output['data'], 'added');

            $response["success"] = true;
            $response["output"] = $output['data'];
            $response["status"] = 200;
            $response["message"] = 'Create '.$type.' successfully.';
            $response["error"] = '';   
            DB::commit();
            return response()->json($response, $response["status"]);         
            } catch (\Throwable $th) {
                DB::rollBack();
                $response["error"] = $th->getMessage();            
                return response()->json($response, $response["status"]);
            }
    }
    
    public function contactsupdate(Request $request,$type,$id)
    {  
        // dd($request->all(),$type,$id);
        try{
            $response = [
            "success" => false,
            "message" => "",
            "status" => 400,
            "output" => [],
            "error" => ""
        ];
        if($request->contact_type_radio == 'business'){
            $validator = Validator::make($request->all(), [
                'contact_type_radio' => 'required',
                'supplier_business_name' => 'required',
                'mobile' => 'required|min:10',
                'email' => 'required|email|unique:contacts,email,'.$id.',id',
                'contact_id' => 'required|unique:contacts,contact_id,'.$id.',id'
            ]);            
        }else{
            $validator = Validator::make($request->all(), [
                'contact_type_radio' => 'required',
                'first_name' =>'required',
                'middle_name' =>'required',
                'last_name' =>'required',
                'mobile' => 'required|min:10',
                'email' => 'required|email|unique:contacts,email,'.$id.',id',
                'contact_id' => 'required|unique:contacts,contact_id,'.$id.',id'
            ]);            
        }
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
            $input['type'] = $type;
            if(isset($request->supplier_business_name) && $request->supplier_business_name!='')
            $input['supplier_business_name'] = (isset($request->supplier_business_name))?$request->supplier_business_name:null;
            if(isset($request->prefix) && $request->prefix!='')
            $input['prefix'] = (isset($request->prefix))?$request->prefix:null;
            if(isset($request->first_name) && $request->first_name!='')
            $input['first_name'] = (isset($request->first_name))?$request->first_name:null;
            if(isset($request->middle_name) && $request->middle_name!='')
            $input['middle_name'] = (isset($request->middle_name))?$request->middle_name:null;
            if(isset($request->last_name) && $request->last_name!='')
            $input['last_name'] = (isset($request->last_name))?$request->last_name:null;
            if(isset($request->tax_number) && $request->tax_number!='')
            $input['tax_number'] = (isset($request->tax_number))?$request->tax_number:null;
            if(isset($request->credit_limit) && $request->credit_limit!='')
            $input['credit_limit'] = (isset($request->credit_limit))?$request->credit_limit:null;
            if(isset($request->pay_term_number) && $request->pay_term_number!='')
            $input['pay_term_number'] = (isset($request->pay_term_number))?$request->pay_term_number:0;
            if(isset($request->pay_term_type) && $request->pay_term_type!='')
            $input['pay_term_type'] = (isset($request->pay_term_type))?$request->pay_term_type:null;
            if(isset($request->mobile) && $request->mobile!='')
            $input['mobile'] = (isset($request->mobile))?$request->mobile:null;
            if(isset($request->landline) && $request->landline!='')
            $input['landline'] = (isset($request->landline))?$request->landline:null;
            if(isset($request->alternate_number) && $request->alternate_number!='')
            $input['alternate_number'] = (isset($request->alternate_number))?$request->alternate_number:null;
            if(isset($request->city) && $request->city!='')
            $input['city'] = (isset($request->city))?$request->city:null;
            if(isset($request->state) && $request->state!='')
            $input['state'] = (isset($request->state))?$request->state:null;
            if(isset($request->country) && $request->country!='')
            $input['country'] = (isset($request->country))?$request->country:null;
            if(isset($request->address_line_1) && $request->address_line_1!='')
            $input['address_line_1'] = (isset($request->address_line_1))?$request->address_line_1:null;
            if(isset($request->address_line_2) && $request->address_line_2!='')
            $input['address_line_2'] = (isset($request->address_line_2))?$request->address_line_2:null;
            if(isset($request->customer_group_id) && $request->customer_group_id!='')
            $input['customer_group_id'] = (isset($request->customer_group_id))?$request->customer_group_id:0;
            if(isset($request->zip_code) && $request->zip_code!='')
            $input['zip_code'] = (isset($request->zip_code))?$request->zip_code:null;
            if(isset($request->contact_id) && $request->contact_id!='')
            $input['contact_id'] = (isset($request->contact_id))?$request->contact_id:null;
            if(isset($request->custom_field1) && $request->custom_field1!='')
            $input['custom_field1'] = (isset($request->custom_field1))?$request->custom_field1:null;
            if(isset($request->custom_field2) && $request->custom_field2!='')
            $input['custom_field2'] = (isset($request->custom_field2))?$request->custom_field2:null;
            if(isset($request->custom_field3) && $request->custom_field3!='')
            $input['custom_field3'] = (isset($request->custom_field3))?$request->custom_field3:null;
            if(isset($request->custom_field4) && $request->custom_field4!='')
            $input['custom_field4'] = (isset($request->custom_field4))?$request->custom_field4:null;
            if(isset($request->custom_field5) && $request->custom_field5!='')
            $input['custom_field5'] = (isset($request->custom_field5))?$request->custom_field5:null;
            if(isset($request->custom_field6) && $request->custom_field6!='')
            $input['custom_field6'] = (isset($request->custom_field6))?$request->custom_field6:null;
            if(isset($request->custom_field7) && $request->custom_field7!='')
            $input['custom_field7'] = (isset($request->custom_field7))?$request->custom_field7:null;
            if(isset($request->custom_field8) && $request->custom_field8!='')
            $input['custom_field8'] = (isset($request->custom_field8))?$request->custom_field8:null;
            if(isset($request->custom_field9) && $request->custom_field9!='')
            $input['custom_field9'] = (isset($request->custom_field9))?$request->custom_field9:null;
            if(isset($request->custom_field10) && $request->custom_field10!='')
            $input['custom_field10'] = (isset($request->custom_field10))?$request->custom_field10:null;
            if(isset($request->email) && $request->email!='')
            $input['email'] = (isset($request->email))?$request->email:null;
            if(isset($request->shipping_address) && $request->shipping_address!='')
            $input['shipping_address'] = (isset($request->shipping_address))?$request->shipping_address:null;
            if(isset($request->position) && $request->position!='')
            $input['position'] = (isset($request->position))?$request->position:null;
            if(isset($request->dob) && $request->dob!='')
            $input['dob'] = (isset($request->dob))?$request->dob:null;
            if(isset($request->status) && $request->status!='')
            $input['status'] = (isset($request->status))?$request->status:null;
            // $input['crm_sourcedob'] = (isset($request->crm_source))?$request->crm_source:null;
            // $input['crm_life_stagedob'] = (isset($request->crm_life_stage))?$request->crm_life_stage:null;
            
        
            $input['shipping_custom_field_details'] = (isset($request->shipping_custom_field_details))?$request->shipping_custom_field_details:null;
           
            $input['name'] = implode(' ', [isset($input['prefix'])?$input['prefix']:'', isset($input['first_name'])?$input['first_name']:'', isset($input['middle_name'])?$input['middle_name']:'', isset($input['last_name'])?$input['last_name']:'']);

            $input['is_export'] = !empty($request->input('is_export')) ? 1 : 0;

            if (!$input['is_export']) {
                unset($input['export_custom_field_1'], $input['export_custom_field_2'], $input['export_custom_field_3'], $input['export_custom_field_4'], $input['export_custom_field_5'], $input['export_custom_field_6']);
            }

            if (!empty($input['dob'])) {
                $input['dob'] = $this->commonUtil->uf_date($input['dob']);
            }

            $input['credit_limit'] = $request->input('credit_limit') != '' ? $this->commonUtil->num_uf($request->input('credit_limit')) : null;
            
            $business_id = Auth::guard('api')->user()->business_id;
            $input['opening_balance'] = $this->commonUtil->num_uf($request->input('opening_balance'));

            if (!$this->moduleUtil->isSubscribed($business_id)) {
                return $this->moduleUtil->expiredResponse();
            }

            $output = $this->contactUtil->updateContact($input, $id, $business_id);

            $this->contactUtil->activityLog($output['data'], 'edited');

                $response["output"] = $output['data'];
                $response["success"] = true;
                $response["status"] = 200;
                $response["message"] = 'Update Account successfully.';
            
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
        $response["message"] = $type.' Update successfully.';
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
  