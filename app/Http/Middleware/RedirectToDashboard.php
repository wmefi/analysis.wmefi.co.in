<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RedirectToDashboard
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
        if (!Auth::guard('admin')->check()) {
            return redirect('/admin/login');
        } else {
            $prefix = Auth::guard('admin')->user()->user_prefix;
            if ($request->route()->getPrefix() != "/$prefix") {
                return redirect("/$prefix/dashboard");
            }
        }
        return $next($request);
    }
}