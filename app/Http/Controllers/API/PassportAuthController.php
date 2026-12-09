<?php

namespace App\Http\Controllers\API;
use Illuminate\Http\Request;
use App\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Routing\Controller;
use Auth;

class PassportAuthController extends Controller
{
    
    public function login (Request $request) {
        $response = [
            "token" => "",
            "success" => false,
            "message" => "",
            "status" => 400,
            "output" => [],
            "error" => ""
        ];
        $validator = Validator::make($request->all(), [
            'username' => 'required',
            'password' => 'required',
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
        $user = User::where('username', $request->username)->first();
        if ($user) {
            if (Hash::check($request->password, $user->password)) {
                $token = $user->createToken('Laravel Password Grant Client')->accessToken;
                $response["token"] = $token;
                $response["success"] = true;
                $response["output"] = $user;
                $response["status"] = 200;
                $response["message"] = 'Login successfully';
                $response["error"] = '';            
                return response()->json($response, $response["status"]);
            } else {
                $response["message"] = "Password mismatch";
                return response()->json($response, $response["status"]);
            }
        } else {
            $response["message"] = "User does not exist";
            return response()->json($response, $response["status"]);
        }
    }

     public function logout (Request $request) {
        $response = [
            "success" => false,
            "message" => "",
            "status" => 400,
            "output" => [],
            "error" => ""
        ];
        if (Auth::guard('api')->check()) {
            Auth::guard('api')->user()->AauthAcessToken()->delete();
         }
        // $token = $request->user()->token();
        // $token->revoke();
        $response['message'] = 'You have been successfully logged out!';
        $response['status'] = 200;
        return response()->json($response, $response["status"]);
    }
}