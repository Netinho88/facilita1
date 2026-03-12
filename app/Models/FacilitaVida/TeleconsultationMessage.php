<?php

namespace App\Models\FacilitaVida;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeleconsultationMessage extends Model
{
    use HasFactory;

    protected $table = 'teleconsultation_messages';

    protected $fillable = [
        'teleconsultation_id',
        'user_id',
        'message',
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

