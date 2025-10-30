<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RoleRedirect
{
    public function handle($request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect('login');
        }

        $user = Auth::user();

        if ($user->hasRole('admin')) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->hasRole('dokter')) {
            return redirect()->route('dokter.dashboard');
        } elseif ($user->hasRole('lab')) {
            return redirect()->route('lab.dashboard');
        }

        return $next($request);
    }
}
