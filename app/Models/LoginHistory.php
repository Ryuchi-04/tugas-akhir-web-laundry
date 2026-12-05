<?php

namespace App\Models;

use App\Support\ClientDetails;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoginHistory extends Model
{
    public const ACTIVITY_LOGIN = 'login';

    public const ACTIVITY_LOGOUT = 'logout';

    protected $fillable = [
        'user_id',
        'user_name',
        'user_email',
        'user_role',
        'activity',
        'ip_address',
        'user_agent',
        'occurred_at',
    ];

    protected $casts = [
        'occurred_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getBrowserAttribute(): string
    {
        return ClientDetails::browser($this->user_agent);
    }

    public function getDeviceAttribute(): string
    {
        return ClientDetails::device($this->user_agent);
    }
}
