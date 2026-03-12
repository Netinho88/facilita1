<?php

namespace App\Models\FacilitaVida;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeleconsultationAccessLog extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'teleconsultation_access_logs';

    protected $fillable = [
        'teleconsultation_id',
        'user_id',
        'event',
        'ip',
        'user_agent',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function teleconsultation()
    {
        return $this->belongsTo(Teleconsultation::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

