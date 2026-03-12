<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdminOtpToken extends Model
{
    use HasFactory;

    protected $fillable = [
        'admin_id',
        'purpose',
        'token',
        'code_hash',
        'expires_at',
        'used_at',
        'ip',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'used_at' => 'datetime',
    ];
}

