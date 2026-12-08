<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Laravel\Sanctum\PersonalAccessToken;
use Symfony\Component\HttpFoundation\Response;


class CheckTokenInactivity
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return $next($request);
        }

        $token = $user->currentAccessToken();

        if (!$token instanceof PersonalAccessToken) {
            return $next($request);
        }

        $lastActivity = $token->last_activity_at;

        // Initialize first activity
        if (!$lastActivity) {
            $token->forceFill([
                'last_activity_at' => now(),
            ])->save();

            return $next($request);
        }

        // Check inactivity (3 seconds for testi ng)
        if (Carbon::parse($lastActivity)->addMinutes(120)->isPast()) {

            $token->delete();

            return response()->json([
                'success' => false,
                'message' => 'Session expired due to inactivity. Please login again.',
            ], 401);
        }

        // Update activity
        $token->forceFill([
            'last_activity_at' => now(),
        ])->save();

        return $next($request);
    }
}
