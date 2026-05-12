<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Debug log: user info dan roles
        $allowedRoles = array_map('trim', $roles);
        \Log::info('[RoleMiddleware] user', [
            'id' => $user->id ?? null,
            'email' => $user->email ?? null,
            'role' => $user->role ?? null,
            'is_active' => $user->is_active ?? null,
            'roles_param' => $roles,
            'allowed_roles_array' => $allowedRoles,
        ]);

        // Check if user account is active
        if (isset($user->is_active) && !$user->is_active) {
            \Log::warning('[RoleMiddleware] Blocked: user nonaktif', ['id' => $user->id ?? null, 'email' => $user->email ?? null]);
            Auth::logout();
            return redirect()->route('login')->withErrors(['email' => 'Akun Anda telah dinonaktifkan. Hubungi admin untuk info lebih lanjut.']);
        }

        $userRole = trim($user->role);
        // Debug: log role check
        \Log::info("[RoleMiddleware] role check", ['user' => $user->email ?? null, 'role' => $userRole, 'allowed' => $roles]);

        // Check if user's role is in the allowed roles
        if (! in_array($userRole, $allowedRoles)) {
            \Log::warning('[RoleMiddleware] Blocked: role not allowed', [
                'user' => $user->email ?? null,
                'role' => $userRole,
                'allowed_roles_array' => $allowedRoles,
                'roles_param' => $roles,
            ]);
            abort(403, 'Akses ditolak.');
        }

        return $next($request);
    }
}
