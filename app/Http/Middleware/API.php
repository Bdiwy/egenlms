<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class API
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle($request, Closure $next, $guard)
    {
        if (Auth::guard($guard)->check()) {
            if (Auth::guard($guard)->user()->status == "Active" or Auth::guard($guard)->user()->status == "Trial") {
                return $next($request);
            } else if (Auth::guard($guard)->user()->status == "Temporarily") {
                return response()->json(['status' => 400, 'data' => ['message' => "Phone number or password is incorrect. Please verify your information and try again."]], 400);
            } else {
                return response()->json(['status' => 400, 'data' => ['message' => "Your Account is " . Auth::guard($guard)->user()->status]], 400);
            }
        }
        return response()->json(['status' => 400, 'data' => ['message' => "Token Expired"]]);
    }
}
