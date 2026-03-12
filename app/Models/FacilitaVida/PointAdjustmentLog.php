<?php

namespace App\Models\FacilitaVida;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PointAdjustmentLog extends Model
{
    use HasFactory;

    protected $table = 'point_adjustment_logs';

    protected $fillable = [
        'admin_id',
        'user_id',
        'delta_pontos',
        'acao',
        'motivo',
    ];

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
