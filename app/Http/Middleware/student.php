<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class student
{
    public function handle(Request $request, Closure $next, $guard = 'student')
    {
        if (Auth::guard($guard)->check()) {
            return $next($request);
        }
        return response()->view('student.login');
    }
}
