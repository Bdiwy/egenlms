<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IsVerified
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, $guard = "student")
    {
        if (!Auth::guard($guard)->check()) {
            return response()->view("$guard.login");
        }
        if ($guard == "teacher") {
            if (Auth::guard("$guard")->user()->status == "Unconfirmed") {
                return $next($request);
            }
        }
        if (Auth::guard("$guard")->user()->status == "Incomplete") {
            Session()->flash('error', 'Please complete your profile first.');
            return response()->view("$guard.verification");
        }
        return $next($request);
    }
}
