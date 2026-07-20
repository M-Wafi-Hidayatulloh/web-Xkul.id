<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AutoLoginStudent
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            $student = \App\Models\User::where('role', 'student')->first();
            if ($student) {
                Auth::login($student);
            }
        }

        return $next($request);
    }
}
