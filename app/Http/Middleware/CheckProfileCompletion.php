<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use App\Models\UserProfile;

class CheckProfileCompletion
{
    public function handle($request, Closure $next)
    {
        if (Auth::check() && !UserProfile::where('user_id', Auth::id())->exists()) {
            if (!$request->is('profile/*')) {
                return redirect()->route('profile.create');
            }
        }

        return $next($request);
    }
}