<?php

namespace App\Http\Controllers\API;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

use App\Category;
use Auth;

class APICategoryController extends Controller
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
      $category_type ='product';


      $category = Category::where('business_id', $business_id)
                ->where('category_type', $category_type)
                ->where('status', 'n')
                ->select(['name', 'short_code', 'description', 'id', 'parent_id'])          
                ->Latest('id')->get();
        $response["success"] = true;
        $response["output"] = $category;
        $response["status"] = 200;
        $response["message"] = 'Category List';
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
          $category_type ='product';
    
    
          $subcategory = Category::where('business_id', $business_id)
                    ->where('category_type', $category_type)
                    ->where('parent_id', $id)
                    ->where('status', 'n')
                    ->Latest('id')->get();
            $response["success"] = true;
            $response["output"] = $subcategory;
            $response["status"] = 200;
            $response["message"] = 'Sub Category List';
            $response["error"] = '';            
            return response()->json($response, $response["status"]);
    }
    public function showCategoryDetails($id)
    {  
        $response = [
            "success" => false,
            "message" => "",
            "status" => 400,
            "output" => [],
            "error" => ""
          ];
          $business_id = Auth::guard('api')->user()->business_id;
          $category_type ='product';
    
    
          $subcategory = Category::with(['sub_categories'])->where('business_id', $business_id)
                    ->where('category_type', $category_type)
                    ->where('id',$id)->first();
            $response["success"] = true;
            $response["output"] = $subcategory;
            $response["status"] = 200;
            $response["message"] = 'Sub Category Details';
            $response["error"] = '';            
            return response()->json($response, $response["status"]);
    }
    public function showSubCategoryDetails($id)
    {  
        $response = [
            "success" => false,
            "message" => "",
            "status" => 400,
            "output" => [],
            "error" => ""
          ];
          $business_id = Auth::guard('api')->user()->business_id;
          $category_type ='product';
    
    
          $subcategory = Category::where('business_id', $business_id)
                    ->where('category_type', $category_type)
                    ->where('id',$id)->first();
            $response["success"] = true;
            $response["output"] = $subcategory;
            $response["status"] = 200;
            $response["message"] = 'Sub Category Details';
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
        'short_code' => 'required'        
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
      $category_type ='product';
      DB::beginTransaction();
      $input = $request->only(['name', 'short_code', 'category_type', 'description']);
      if (!empty($request->input('add_as_sub_cat')) &&  $request->input('add_as_sub_cat') == 1 && !empty($request->input('parent_id'))) {
          $input['parent_id'] = $request->input('parent_id');
      } else {
          $input['parent_id'] = 0;
      }
      $input['business_id'] = Auth::guard('api')->user()->business_id;
      $input['created_by'] =Auth::guard('api')->user()->id;
      $input['category_type'] =$category_type;

      $category = Category::create($input);
        $response["success"] = true;
        $response["output"] = $category;
        $response["status"] = 200;
        $response["message"] = 'Create Category successfully.';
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
        $category = Category::find($id);
        if(!$category){
            $response["error"] = 'Record Not found'; 
            return response()->json($response, $response["status"]);     
        }
        if(isset($request->name) && $request->name)
        $category->name =$request->name;
        if(isset($request->short_code) && $request->short_code)
        $category->short_code =$request->short_code;
        if(isset($request->description) && $request->description)
        $category->description = (isset($request->description))?$request->description:null;
         
      if (!empty($request->input('add_as_sub_cat')) &&  $request->input('add_as_sub_cat') == 1 && !empty($request->input('parent_id'))) {
            $category->parent_id = $request->input('parent_id');
        } else {
            $category->parent_id = 0;
        }
        if(isset($request->status) && $request->status !='')
        $category->status =$request->status;
        $category->save();
        $response["success"] = true;
        $response["output"] = $category;
        $response["status"] = 200;
        $response["message"] = 'Update Category successfully.';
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
  