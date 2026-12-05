<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class TrackUserActivity
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user instanceof User) {
            DB::table('users')
                ->where('id', $user->getKey())
                ->update([
                    'is_online' => true,
                    'last_seen_at' => now(),
                    'last_ip_address' => $request->ip(),
                    'last_user_agent' => $request->userAgent(),
                ]);
        }

        return $next($request);
    }
}
