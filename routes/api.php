<?php

use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
    // Route::group(['middleware' => ['cors', 'json.response']], function () {
        Route::post('login', 'API\PassportAuthController@login')->name('login.api');
        Route::middleware('api.auth')->group(function () {
            Route::post('logout', 'API\PassportAuthController@logout');
            Route::get('userlist', 'API\APIUserContrroler@userlist');
            
            // Account Type
            Route::resource('accounttypes', 'API\APIAccountTypeController');
            // Account 
            Route::resource('accounts', 'API\APIAccountController');
            // Product Module
            Route::resource('products', 'API\APIProductController');
            Route::post('updateproducts/{id}', 'API\APIProductController@updateproducts');
            Route::get('barcode_types', 'API\APIProductController@barcode_types');
            // Customer and supplier Module
            Route::post('contactsstore/{type}', 'API\APIContactController@contactsstore');
            Route::get('contactsindex/{type}', 'API\APIContactController@contactsindex');
            Route::get('contactsDetails/{type}/{id}', 'API\APIContactController@contactsDetails');
            Route::post('contactsupdate/{type}/{id}', 'API\APIContactController@contactsupdate');
            Route::resource('contacts', 'API\APIProductController');
            // Unit Module
            Route::resource('units', 'API\APIUnitController');
            // Brands Module
            Route::resource('brands', 'API\APIBrandController');
            // Category Module
            Route::resource('categories', 'API\APICategoryController');
            Route::get('showCategoryDetails/{id}', 'API\APICategoryController@showCategoryDetails');
            Route::get('showSubCategoryDetails/{id}', 'API\APICategoryController@showSubCategoryDetails');
            // Tax Module
            Route::resource('taxes', 'API\APITaxController');
            Route::resource('group-taxes', 'API\APIGroupTaxController');
            // Purchase Module
            Route::resource('purchases', 'API\APIPurchaseController');
            // Purchase Order Module
            Route::resource('purchase-order', 'API\APIPurchaseOrderController');
            // // Sells Module
            // Route::resource('sells', 'API\APISellController');
            // Sells Module
            Route::resource('sells', 'API\APISellController');
            Route::get('sells_draft', 'API\APISellController@sells_draft_index');
            
            // Invoice Schemes Module
            Route::resource('invoice-schemes', 'API\APIInvoiceSchemeController');
            
            // types-of-service Module
            Route::resource('types-of-service', 'API\APITypesOfServiceController');
            
            // Sell return  Module
            Route::resource('sell-return', 'API\APISellReturnController');
            // Purchase return  Module
            Route::resource('purchase-return', 'API\APIPurchaseReturnController');
            // Purchase add payment  Module
            Route::post('add-purchase-payment', 'API\APIPurchaseReturnController@add_purchase_payment');
            // Stock Transfers  Module
            Route::post('add-purchase-payment', 'API\APIPurchaseReturnController@add_purchase_payment');
            // Stock Transfers  Module
            Route::resource('stock-transfers', 'API\APIStockTransferController');
            // Add Business Location  Module
            Route::resource('business-location', 'API\APIBusinessLocationController');
            // Expense Categories  Module
            Route::resource('expense-categories', 'API\APIExpenseCategoryController');
            // Expense   Module
            Route::resource('expense', 'API\APIExpenseController');


        });
    // });