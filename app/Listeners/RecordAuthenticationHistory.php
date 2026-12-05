<?php

namespace App\Listeners;

use App\Models\LoginHistory;
use App\Models\User;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;

class RecordAuthenticationHistory
{
    public function handle(Login|Logout $event): void
    {
        $user = $event->user;

        if (! $user instanceof User) {
            return;
        }

        $request = request();
        $occurredAt = now();

        LoginHistory::create([
            'user_id' => $user->getKey(),
            'user_name' => $user->name,
            'user_email' => $user->email,
            'user_role' => $user->role,
            'activity' => $event instanceof Login
                ? LoginHistory::ACTIVITY_LOGIN
                : LoginHistory::ACTIVITY_LOGOUT,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'occurred_at' => $occurredAt,
        ]);

        $user->forceFill([
            'is_online' => $event instanceof Login,
            'last_seen_at' => $occurredAt,
            'last_ip_address' => $request->ip(),
            'last_user_agent' => $request->userAgent(),
        ])->saveQuietly(['timestamps' => false]);
    }
}
