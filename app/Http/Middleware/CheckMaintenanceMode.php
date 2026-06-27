<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;

class CheckMaintenanceMode
{
    public function handle(Request $request, Closure $next)
    {
        $isMaintenanceOn = Setting::get('maintenance_mode', '0') === '1';

        if (!$isMaintenanceOn) {
            return $next($request);
        }

        // Always allow admin/staff through so they can turn it off again
        if (auth()->check() && auth()->user()->hasAnyRole(['super-admin', 'admin', 'instructor', 'moderator'])) {
            return $next($request);
        }

        // Always allow the login route through (so an admin can log in to disable it)
        if ($request->routeIs('login') || $request->routeIs('login.post') || $request->is('admin*')) {
            return $next($request);
        }

        $message = Setting::get('maintenance_message', "We'll be back soon! We're performing scheduled maintenance.");

        return response()->view('frontend.maintenance', compact('message'), 503);
    }
}
