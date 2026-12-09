<?php

namespace App\Http\Controllers\API;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use App\Account;

use App\AccountTransaction;
use App\BusinessLocation;
use App\ExpenseCategory;
use App\TaxRate;
use App\Transaction;
use App\User;
use App\Utils\ModuleUtil;
use App\Utils\TransactionUtil;
use Auth;
use Illuminate\Support\Str;
use App\Contact;

class APIExpenseController extends Controller
{
  public function __construct(TransactionUtil $transactionUtil, ModuleUtil $moduleUtil)
  {
      $this->transactionUtil = $transactionUtil;
      $this->moduleUtil = $moduleUtil;
      $this->dummyPaymentLine = ['method' => 'cash', 'amount' => 0, 'note' => '', 'card_transaction_number' => '', 'card_number' => '', 'card_type' => '', 'card_holder_name' => '', 'card_month' => '', 'card_year' => '', 'card_security' => '', 'cheque_number' => '', 'bank_account_number' => '',
      'is_return' => 0, 'transaction_no' => ''];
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
        $expenses = Transaction::leftJoin('expense_categories AS ec', 'transactions.expense_category_id', '=', 'ec.id')
        ->join(
            'business_locations AS bl',
            'transactions.location_id',
            '=',
            'bl.id'
        )
        ->leftJoin('tax_rates as tr', 'transactions.tax_id', '=', 'tr.id')
        ->leftJoin('users AS U', 'transactions.expense_for', '=', 'U.id')
        ->leftJoin('users AS usr', 'transactions.created_by', '=', 'usr.id')
        ->leftJoin('contacts AS c', 'transactions.contact_id', '=', 'c.id')
        ->leftJoin(
            'transaction_payments AS TP',
            'transactions.id',
            '=',
            'TP.transaction_id'
        )
        ->where('transactions.business_id', $business_id)
        ->whereIn('transactions.type', ['expense', 'expense_refund'])
        ->select(
            'transactions.id',
            'transactions.document',
            'transaction_date',
            'ref_no',
            'ec.name as category',
            'payment_status',
            'additional_notes',
            'final_total',
            'transactions.is_recurring',
            'transactions.recur_interval',
            'transactions.recur_interval_type',
            'transactions.recur_repetitions',
            'transactions.subscription_repeat_on',
            'bl.name as location_name',
            DB::raw("CONCAT(COALESCE(U.surname, ''),' ',COALESCE(U.first_name, ''),' ',COALESCE(U.last_name,'')) as expense_for"),
            DB::raw("CONCAT(tr.name ,' (', tr.amount ,' )') as tax"),
            DB::raw('SUM(TP.amount) as amount_paid'),
            DB::raw("CONCAT(COALESCE(usr.surname, ''),' ',COALESCE(usr.first_name, ''),' ',COALESCE(usr.last_name,'')) as added_by"),
            'transactions.recur_parent_id',
            'c.name as contact_name',
            'transactions.type'
        )
        ->with(['recurring_parent'])
        ->groupBy('transactions.id')

            // //Add condition for expense for,used in sales representative expense report & list of expense
            // if (request()->has('expense_for')) {
            // $expense_for = request()->get('expense_for');
            // if (!empty($expense_for)) {
            //     $expenses->where('transactions.expense_for', $expense_for);
            // }
            // }

            // if (request()->has('contact_id')) {
            // $contact_id = request()->get('contact_id');
            // if (!empty($contact_id)) {
            //     $expenses->where('transactions.contact_id', $contact_id);
            // }
            // }

            // //Add condition for location,used in sales representative expense report & list of expense
            // if (request()->has('location_id')) {
            // $location_id = request()->get('location_id');
            // if (!empty($location_id)) {
            //     $expenses->where('transactions.location_id', $location_id);
            // }
            // }

            // //Add condition for expense category, used in list of expense,
            // if (request()->has('expense_category_id')) {
            // $expense_category_id = request()->get('expense_category_id');
            // if (!empty($expense_category_id)) {
            //     $expenses->where('transactions.expense_category_id', $expense_category_id);
            // }
            // }

            // //Add condition for start and end date filter, uses in sales representative expense report & list of expense
            // if (!empty(request()->start_date) && !empty(request()->end_date)) {
            // $start = request()->start_date;
            // $end =  request()->end_date;
            // $expenses->whereDate('transaction_date', '>=', $start)
            //         ->whereDate('transaction_date', '<=', $end);
            // }

            // //Add condition for expense category, used in list of expense,
            // if (request()->has('expense_category_id')) {
            // $expense_category_id = request()->get('expense_category_id');
            // if (!empty($expense_category_id)) {
            //     $expenses->where('transactions.expense_category_id', $expense_category_id);
            // }
            // }

            // $permitted_locations = auth()->user()->permitted_locations();
            // if ($permitted_locations != 'all') {
            // $expenses->whereIn('transactions.location_id', $permitted_locations);
            // }

            // //Add condition for payment status for the list of expense
            // if (request()->has('payment_status')) {
            // $payment_status = request()->get('payment_status');
            // if (!empty($payment_status)) {
            //     $expenses->where('transactions.payment_status', $payment_status);
            // }
            // }

            // $is_admin = $this->moduleUtil->is_admin(auth()->user(), $business_id);
            // if (!$is_admin && !auth()->user()->can('all_expense.access')) {
            // $user_id = auth()->user()->id;
            // $expenses->where(function ($query) use ($user_id) {
            //         $query->where('transactions.created_by', $user_id)
            //         ->orWhere('transactions.expense_for', $user_id);
            //     });
            // }

          ->where('is_delete_status', 'n')
          ->Latest('id')->get();
        $response["success"] = true;
        $response["output"] = $expenses;
        $response["status"] = 200;
        $response["message"] = 'Expenses List';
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
        $business_id =Auth::guard('api')->user()->business_id;
        $expenses = Transaction::leftJoin('expense_categories AS ec', 'transactions.expense_category_id', '=', 'ec.id')
        ->join(
            'business_locations AS bl',
            'transactions.location_id',
            '=',
            'bl.id'
        )
        ->leftJoin('tax_rates as tr', 'transactions.tax_id', '=', 'tr.id')
        ->leftJoin('users AS U', 'transactions.expense_for', '=', 'U.id')
        ->leftJoin('users AS usr', 'transactions.created_by', '=', 'usr.id')
        ->leftJoin('contacts AS c', 'transactions.contact_id', '=', 'c.id')
        ->leftJoin(
            'transaction_payments AS TP',
            'transactions.id',
            '=',
            'TP.transaction_id'
        )
        ->where('transactions.business_id', $business_id)
        ->whereIn('transactions.type', ['expense', 'expense_refund'])
        ->select(
            'transactions.id',
            'transactions.document',
            'transaction_date',
            'ref_no',
            'ec.name as category',
            'payment_status',
            'additional_notes',
            'final_total',
            'transactions.is_recurring',
            'transactions.recur_interval',
            'transactions.recur_interval_type',
            'transactions.recur_repetitions',
            'transactions.subscription_repeat_on',
            'bl.name as location_name',
            DB::raw("CONCAT(COALESCE(U.surname, ''),' ',COALESCE(U.first_name, ''),' ',COALESCE(U.last_name,'')) as expense_for"),
            DB::raw("CONCAT(tr.name ,' (', tr.amount ,' )') as tax"),
            DB::raw('SUM(TP.amount) as amount_paid'),
            DB::raw("CONCAT(COALESCE(usr.surname, ''),' ',COALESCE(usr.first_name, ''),' ',COALESCE(usr.last_name,'')) as added_by"),
            'transactions.recur_parent_id',
            'c.name as contact_name',
            'transactions.type'
        )
        ->with(['recurring_parent'])
           ->where('id',$id)->get();
        $response["success"] = true;
        $response["output"] = $expenses;
        $response["status"] = 200;
        $response["message"] = 'Expence Details';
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
        'location_id' => 'required',
        'transaction_date' => 'required',
        'final_total' => 'required',
        'recur_interval' => 'required',
        'payment' => 'required',
        'document' => 'file|max:'. (config('constants.document_size_limit') / 1000)    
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
       $business_id =Auth::guard('api')->user()->business_id;
       $user_id =Auth::guard('api')->user()->id;
       $expense = $this->transactionUtil->createExpense($request, $business_id, $user_id,true,'api');

       $this->transactionUtil->activityLog($expense, 'added');
       
        $response["success"] = true;
        $response["output"] = $expense;
        $response["status"] = 200;
        $response["message"] = __('expense.expense_add_success');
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
        'location_id' => 'required',
        'transaction_date' => 'required',
        'final_total' => 'required',
        'recur_interval' => 'required',
        'payment' => 'required',
        'document' => 'file|max:'. (config('constants.document_size_limit') / 1000)           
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
        $business_id =Auth::guard('api')->user()->business_id;      
        $expense = $this->transactionUtil->updateExpense($request, $id, $business_id,true,'api');

        $this->transactionUtil->activityLog($expense, 'edited');
      
        $response["success"] = true;
        $response["output"] = $expense;
        $response["status"] = 200;
        $response["message"] = __("expense.expense_update_success");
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
  