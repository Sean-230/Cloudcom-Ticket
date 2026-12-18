<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SupabaseAuth
{
    public function handle(Request $request, Closure $next, ?string $role = null)
    {
        $user = $request->session()->get('sb_user');

        if (! $user) {
            return redirect()->guest(route('login'));
        }

        abort_if($role === 'admin' && ! $user['is_admin'], 403);

        return $next($request);
    }
}
