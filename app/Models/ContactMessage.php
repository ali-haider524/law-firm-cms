<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $casts = [
        'read_at' => 'datetime',
    ];

    protected $fillable = [
        'name',
        'email',
        'phone',
        'service_interest',
        'subject',
        'message',
        'status',
        'source',
        'ip_address',
        'user_agent',
        'referrer',
        'internal_notes',
        'read_at',
    ];

    public function scopeLatestFirst(Builder $query): Builder
    {
        return $query->latest();
    }
}
