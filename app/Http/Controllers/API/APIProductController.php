<?php

namespace App\Http\Controllers\API;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

use App\Brands;
use App\Business;
use App\BusinessLocation;
use App\Category;
use App\Media;
use App\Product;
use App\ProductVariation;
use App\PurchaseLine;
use App\SellingPriceGroup;
use App\TaxRate;
use App\Unit;
use App\Utils\ModuleUtil;
use App\Utils\ProductUtil;
use App\Variation;
use App\VariationGroupPrice;
use App\VariationLocationDetails;
use App\VariationTemplate;
use App\Warranty;
use Auth;

class APIProductController extends Controller
{
     /**
     * All Utils instance.
     *
     */
    protected $productUtil;
    protected $moduleUtil;

    private $barcode_types;

    /**
     * Constructor
     *
     * @param ProductUtils $product
     * @return void
     */
    public function __construct(ProductUtil $productUtil, ModuleUtil $moduleUtil)
    {
        $this->productUtil = $productUtil;
        $this->moduleUtil = $moduleUtil;

        //barcode types
        $this->barcode_types = $this->productUtil->barcode_types();
    }
  
    public function barcode_types(Request $request)
    {  
        $response = [
            "success" => false,
            "message" => "",
            "status" => 400,
            "output" => [],
            "error" => ""
          ];
        $this->productUtil->barcode_types();
        $response["success"] = true;
        $response["output"] = $this->productUtil->barcode_types();
        $response["status"] = 200;
        $response["message"] = 'Barcode List';
        $response["error"] = '';            
        return response()->json($response, $response["status"]);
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
      $productdata = Product::select('products.*','units.id as unit_id','units.actual_name','units.short_name','units.allow_decimal','brands.id as brand_id','brands.name as brand_name','v.id as variation_id','v.name as variation_name','v.sub_sku as variation_sku_code')->with(['media'])
      ->leftJoin('brands', 'products.brand_id', '=', 'brands.id')
      ->join('units', 'products.unit_id', '=', 'units.id')
      ->leftJoin('categories as c1', 'products.category_id', '=', 'c1.id')
      ->leftJoin('categories as c2', 'products.sub_category_id', '=', 'c2.id')
      ->leftJoin('tax_rates', 'products.tax', '=', 'tax_rates.id')
      ->join('variations as v', 'v.product_id', '=', 'products.id')
      ->leftJoin('variation_location_details as vld', 'vld.variation_id', '=', 'v.id')
      ->where('products.business_id', Auth::guard('api')->user()->business_id)
      ->where('products.type', '!=', 'modifier')->get();
        $response["success"] = true;
        $response["output"] = $productdata;
        $response["status"] = 200;
        $response["message"] = 'Product List';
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
           
      $details = Product::where('business_id', $business_id)
      ->where('id', $id)
      ->with(['product_variations'])
      ->first();
    
        $response["success"] = true;
        $response["output"] = $details;
        $response["status"] = 200;
        $response["message"] = 'Product Details';
        $response["error"] = '';            
        return response()->json($response, $response["status"]);
    }
    public function store(Request $request)
    {
        $response = [
        "success" => false,
        "message" => "",
        "status" => 400,
        "output" => [],
        "error" => ""
      ];
      $validator = Validator::make($request->all(), [
        'name' => 'required',
        'sku' => 'required',
        'barcode_type' => 'required',
        'unit_id' => 'required',
        'brand_id' => 'required',
        'tax' => 'required',
        'type' => 'required',
        'alert_quantity' => 'required',
        'tax_type' => 'required',
        'weight' => 'required',        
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
      try {
            $business_id = Auth::guard('api')->user()->business_id;
            $form_fields = ['name', 'brand_id', 'unit_id', 'category_id', 'tax', 'barcode_type','tax_type', 'sku',
            'alert_quantity', 'type', 'sub_unit_ids', 'sub_category_id', 'weight', 'product_custom_field1', 'product_custom_field2', 'product_custom_field3', 'product_custom_field4', 'product_description'];

       
            $module_form_fields = $this->moduleUtil->getModuleFormField('product_form_fields');
            if (!empty($module_form_fields)) {
                $form_fields = array_merge($form_fields, $module_form_fields);
            }
            
            $product_details = $request->only($form_fields);
            $product_details['business_id'] = $business_id;
            $product_details['created_by'] = Auth::guard('api')->user()->id;

            $product_details['enable_stock'] = (!empty($request->input('enable_stock')) &&  $request->input('enable_stock') == 1) ? 1 : 0;
            $product_details['not_for_selling'] = (!empty($request->input('not_for_selling')) &&  $request->input('not_for_selling') == 1) ? 1 : 0;

        

            // $expiry_enabled = $request->session()->get('business.enable_product_expiry');
            $expiry_enabled = Auth::guard('api')->user()->business->enable_product_expiry;
            if (!empty($request->input('expiry_period_type')) && !empty($request->input('expiry_period')) && !empty($expiry_enabled) && ($product_details['enable_stock'] == 1)) {
                $product_details['expiry_period_type'] = $request->input('expiry_period_type');
                $product_details['expiry_period'] = $this->productUtil->num_uf($request->input('expiry_period'));
            }

            if (!empty($request->input('enable_sr_no')) &&  $request->input('enable_sr_no') == 1) {
                $product_details['enable_sr_no'] = 1 ;
            }

            //upload document
            $product_details['image'] = $this->productUtil->uploadFile($request, 'image', config('constants.product_img_path'), 'image');
            // $common_settings = session()->get('business.common_settings');
            $common_settings = Auth::guard('api')->user()->business->common_settings;
            $product_details['warranty_id'] = !empty($request->input('warranty_id')) ? $request->input('warranty_id') : null;
            DB::beginTransaction();
            $product = Product::create($product_details);
            if (empty(trim($request->input('sku')))) {
                $sku = $this->productUtil->generateProductSku($product->id);
                $product->sku = $sku;
                $product->save();
            }
            //Add product locations
            $product_locations = $request->input('product_locations');
            if (!empty($product_locations)) {
                $product->product_locations()->sync(explode(",",$product_locations));
            }
            
            if ($product->type == 'single') {
                $this->productUtil->createSingleProductVariation($product->id, $product->sku, $request->input('single_dpp'), $request->input('single_dpp_inc_tax'), $request->input('profit_percent'), $request->input('single_dsp'), $request->input('single_dsp_inc_tax'));
            } elseif ($product->type == 'variable') {
                if (!empty($request->input('product_variation'))) {
                    $input_variations = $request->input('product_variation');
                    $this->productUtil->createVariableProductVariations($product->id, $input_variations);
                }
            } elseif ($product->type == 'combo') {

                //Create combo_variations array by combining variation_id and quantity.
                $combo_variations = [];
                if (!empty($request->input('composition_variation_id'))) {
                    $composition_variation_id = $request->input('composition_variation_id');
                    $quantity = $request->input('quantity');
                    $unit = $request->input('unit');

                    foreach ($composition_variation_id as $key => $value) {
                        $combo_variations[] = [
                                'variation_id' => $value,
                                'quantity' => $this->productUtil->num_uf($quantity[$key]),
                                'unit_id' => $unit[$key]
                            ];
                    }
                }

                $this->productUtil->createSingleProductVariation($product->id, $product->sku, $request->input('item_level_purchase_price_total'), $request->input('purchase_price_inc_tax'), $request->input('profit_percent'), $request->input('selling_price'), $request->input('selling_price_inc_tax'), $combo_variations);
            }

            //Add product racks details.
            $product_racks = $request->get('product_racks', null);
            if (!empty($product_racks)) {
                $this->productUtil->addRackDetails($business_id, $product->id, $product_racks);
            }

            //Set Module fields
            if (!empty($request->input('has_module_data'))) {
                $this->moduleUtil->getModuleData('after_product_saved', ['product' => $product, 'request' => $request]);
            }
            // dd($product->business_id, $product, $request, 'product_brochure', true);
            Media::uploadMedia($product->business_id, $product, $request, 'product_brochure', true);
            $details = Product::where('business_id', $business_id)
      ->where('id', $product->id)
      ->with(['product_variations'])
      ->first();
            $response["success"] = true;
            $response["output"] = $details;
            $response["status"] = 200;
            $response["message"] = 'Create Product successfully.';
            $response["error"] = '';   
            DB::commit();
            return response()->json($response, $response["status"]);         
            } catch (\Throwable $th) {
                DB::rollBack();
                $response["error"] = $th->getMessage();            
                return response()->json($response, $response["status"]);
            }
        
    }
    public function updateproducts(Request $request,$id)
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
        'sku' => 'required',
        'barcode_type' => 'required',
        'unit_id' => 'required',
        'brand_id' => 'required',
        'tax' => 'required',
        'type' => 'required',
        'alert_quantity' => 'required',
        'tax_type' => 'required',
        'weight' => 'required',
    ]);
    DB::beginTransaction();
    $business_id = Auth::guard('api')->user()->business_id;
    $product_details = $request->only(['name', 'brand_id', 'unit_id', 'category_id', 'tax', 'barcode_type', 'sku', 'alert_quantity', 'tax_type', 'weight', 'product_custom_field1', 'product_custom_field2', 'product_custom_field3', 'product_custom_field4', 'product_description', 'sub_unit_ids']);
    
    $product = Product::where('business_id', $business_id)
    ->where('id', $id)
    ->with(['product_variations'])
    ->first();
    
    $module_form_fields = $this->moduleUtil->getModuleFormField('product_form_fields');
    if (!empty($module_form_fields)) {
        foreach ($module_form_fields as $column) {
            $product->$column = $request->input($column);
        }
    }
    
        $product->name = $product_details['name'];
        $product->brand_id = $product_details['brand_id'];
        $product->unit_id = $product_details['unit_id'];
        $product->category_id = $product_details['category_id'];
        $product->tax = $product_details['tax'];
        $product->barcode_type = $product_details['barcode_type'];
        $product->sku = $product_details['sku'];
        $product->alert_quantity = $product_details['alert_quantity'];
        $product->tax_type = $product_details['tax_type'];
        $product->weight = $product_details['weight'];
        $product->product_custom_field1 = $product_details['product_custom_field1'];
        $product->product_custom_field2 = $product_details['product_custom_field2'];
        $product->product_custom_field3 = $product_details['product_custom_field3'];
        $product->product_custom_field4 = $product_details['product_custom_field4'];
        $product->product_description = $product_details['product_description'];
        $product->sub_unit_ids = !empty($product_details['sub_unit_ids']) ? $product_details['sub_unit_ids'] : null;
        $product->warranty_id = !empty($request->input('warranty_id')) ? $request->input('warranty_id') : null;
        
        if (!empty($request->input('enable_stock')) &&  $request->input('enable_stock') == 1) {
            $product->enable_stock = 1;
        } else {
            $product->enable_stock = 0;
        }
        
        $product->not_for_selling = (!empty($request->input('not_for_selling')) &&  $request->input('not_for_selling') == 1) ? 1 : 0;
        
        if (!empty($request->input('sub_category_id'))) {
            $product->sub_category_id = $request->input('sub_category_id');
        } else {
            $product->sub_category_id = null;
        }
        
        $expiry_enabled = Auth::guard('api')->user()->business->enable_product_expiry;
        if (!empty($expiry_enabled)) {
            if (!empty($request->input('expiry_period_type')) && !empty($request->input('expiry_period')) && ($product->enable_stock == 1)) {
                $product->expiry_period_type = $request->input('expiry_period_type');
                $product->expiry_period = $this->productUtil->num_uf($request->input('expiry_period'));
            } else {
                $product->expiry_period_type = null;
                $product->expiry_period = null;
            }
        }
        
        if (!empty($request->input('enable_sr_no')) &&  $request->input('enable_sr_no') == 1) {
            $product->enable_sr_no = 1;
        } else {
            $product->enable_sr_no = 0;
        }
        
        //upload document
        $file_name = $this->productUtil->uploadFile($request, 'image', config('constants.product_img_path'), 'image');
        if (!empty($file_name)) {
            
            //If previous image found then remove
            if (!empty($product->image_path) && file_exists($product->image_path)) {
                unlink($product->image_path);
            }
            
            $product->image = $file_name;
            //If product image is updated update woocommerce media id
            if (!empty($product->woocommerce_media_id)) {
                $product->woocommerce_media_id = null;
            }
        }
        
        $product->save();
        $product->touch();
        
        //Add product locations
        $product_locations = !empty($request->input('product_locations')) ?
        $request->input('product_locations') : [];
        // $product->product_locations()->sync($product_locations);
        $product->product_locations()->sync(explode(",",$product_locations));

        
        if ($product->type == 'single') {
            $single_data = $request->only(['single_variation_id', 'single_dpp', 'single_dpp_inc_tax', 'single_dsp_inc_tax', 'profit_percent', 'single_dsp']);
            $variation = Variation::find($single_data['single_variation_id']);
            $variation->sub_sku = $product_details['sku'];
            $variation->default_purchase_price = $this->productUtil->num_uf($single_data['single_dpp']);
            $variation->dpp_inc_tax = $this->productUtil->num_uf($single_data['single_dpp_inc_tax']);
            $variation->profit_percent = $this->productUtil->num_uf($single_data['profit_percent']);
            $variation->default_sell_price = $this->productUtil->num_uf($single_data['single_dsp']);
            $variation->sell_price_inc_tax = $this->productUtil->num_uf($single_data['single_dsp_inc_tax']);
            $variation->save();
            
            Media::uploadMedia($product->business_id, $variation, $request, 'variation_images');
        } elseif ($product->type == 'variable') {
            //Update existing variations
          $input_variations_edit = $request->get('product_variation_edit');
          if (!empty($input_variations_edit)) {
              $this->productUtil->updateVariableProductVariations($product->id, $input_variations_edit);
            }
            
            //Add new variations created.
            $input_variations = $request->input('product_variation');
            if (!empty($input_variations)) {
                $this->productUtil->createVariableProductVariations($product->id, $input_variations);
            }
        } elseif ($product->type == 'combo') {
            
            //Create combo_variations array by combining variation_id and quantity.
            $combo_variations = [];
          if (!empty($request->input('composition_variation_id'))) {
              $composition_variation_id = $request->input('composition_variation_id');
              $quantity = $request->input('quantity');
              $unit = $request->input('unit');
              
              foreach ($composition_variation_id as $key => $value) {
                  $combo_variations[] = [
                      'variation_id' => $value,
                      'quantity' => $quantity[$key],
                      'unit_id' => $unit[$key]
                    ];
                }
            }
            $variation = Variation::find($request->input('combo_variation_id'));
            $variation->sub_sku = $product_details['sku'];
            $variation->default_purchase_price = $this->productUtil->num_uf($request->input('item_level_purchase_price_total'));
            $variation->dpp_inc_tax = $this->productUtil->num_uf($request->input('purchase_price_inc_tax'));
            $variation->profit_percent = $this->productUtil->num_uf($request->input('profit_percent'));
            $variation->default_sell_price = $this->productUtil->num_uf($request->input('selling_price'));
            $variation->sell_price_inc_tax = $this->productUtil->num_uf($request->input('selling_price_inc_tax'));
            $variation->combo_variations = $combo_variations;
            $variation->save();
        }
        
        //Add product racks details.
        $product_racks = $request->get('product_racks', null);
        if (!empty($product_racks)) {
            $this->productUtil->addRackDetails($business_id, $product->id, $product_racks);
        }

        $product_racks_update = $request->get('product_racks_update', null);
        if (!empty($product_racks_update)) {
            $this->productUtil->updateRackDetails($business_id, $product->id, $product_racks_update);
        }
        
        //Set Module fields
      if (!empty($request->input('has_module_data'))) {
          $this->moduleUtil->getModuleData('after_product_saved', ['product' => $product, 'request' => $request]);
        }
        
        Media::uploadMedia($product->business_id, $product, $request, 'product_brochure', true);
        
        $response["success"] = true;
        $response["output"] = $product;
        $response["status"] = 200;
        $response["message"] = 'Update Account Type successfully.';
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
  