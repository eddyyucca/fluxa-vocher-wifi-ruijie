<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminPasswordAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->get('voucher_admin_logged_in')) {
            return redirect()->route('login');
        }

        return $next($request);
    }
}
