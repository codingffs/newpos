<?php

namespace App\Http\Controllers\API;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Routing\Controller;

use App\User;
use Auth;

class APIUserContrroler extends Controller
{
  
    public function userlist(Request $request)
    {  $response = [
        "success" => false,
        "message" => "",
        "status" => 400,
        "output" => [],
        "error" => ""
    ];
        $userData =  User::get();
        $response["success"] = true;
        $response["output"] = $userData;
        $response["status"] = 200;
        $response["message"] = 'User Listing';
        $response["error"] = '';            
        return response($response, 200);
    }
  
}