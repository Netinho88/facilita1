<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdminSecurityAttempt extends Model
{
    use HasFactory;

    protected $fillable = [
        'admin_id',
        'tentativa_tipo',
        'tentativas',
        'ultimo_erro_at',
    ];

    protected $casts = [
        'ultimo_erro_at' => 'datetime',
    ];
}

