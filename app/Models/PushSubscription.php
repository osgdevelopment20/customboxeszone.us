<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A browser that turned on dashboard alerts (see App\Support\AdminAlerts).
 */
class PushSubscription extends Model
{
    protected $fillable = ['user_id', 'endpoint', 'endpoint_hash', 'public_key', 'auth_token', 'user_agent', 'last_used_at'];

    protected $hidden = ['public_key', 'auth_token'];

    protected $casts = [
        'last_used_at' => 'datetime',
    ];

    public static function hashEndpoint(string $endpoint): string
    {
        return hash('sha256', $endpoint);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
