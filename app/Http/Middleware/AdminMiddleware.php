<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Необходимо войти в систему');
        }

        if (!Auth::user()->isAdmin()) {
            return redirect()->route('shop')->with('error', 'Доступ запрещён');
        }

        return $next($request);
    }
}
