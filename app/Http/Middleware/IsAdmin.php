<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        abort_unless($request->user() && $request->user()->isAdmin(), 403, 'Yêu cầu quyền quản trị.');
        return $next($request);
    }
}
