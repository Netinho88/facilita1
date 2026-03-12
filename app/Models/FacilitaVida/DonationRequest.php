<?php

namespace App\Models\FacilitaVida;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DonationRequest extends Model
{
    use HasFactory;

    protected $table = 'donation_requests';

    protected $fillable = [
        'hospital_id',
        'blood_type',
        'quantidade',
        'urgencia',
        'mensagem',
        'status',
    ];

    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }

    public function responses()
    {
        return $this->hasMany(DonationResponse::class);
    }
}
