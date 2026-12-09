<?php

namespace App\Http\Middleware;
use Illuminate\Support\Facades\Auth;

use Closure;

class APIAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        
        if (Auth::guard('api')->check() && (in_array('api',$request->route()->getAction('middleware')))) {
            return $next($request);
        } else {
            if(!(in_array('api',$request->route()->getAction('middleware')))){
                return $next($request);
            }else{
                $message = ["message" => "UnAuthorisation"];
                return response($message, 401);
            }
        }
    }
}
