<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SetFilamentLocale
{
    public function handle(Request $request, Closure $next)
    {
        app()->setLocale('ru');

        return $next($request);
    }
}
