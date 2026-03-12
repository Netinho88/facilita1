<?php

namespace App\Models\FacilitaVida;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hospital extends Model
{
    use HasFactory;

    protected $table = 'hospitals';

    protected $fillable = [
        'user_id',
        'nome_oficial',
        'tipo',
        'nif',
        'licenca_path',
        'email_institucional',
        'telefone_institucional',
        'provincia',
        'municipio',
        'bairro',
        'endereco',
        'latitude',
        'longitude',
        'horario_funcionamento',
        'atendimento_24h',
        'aceita_seguro',
        'teleconsulta_ativa',
        'teleconsulta_preco',
        'teleconsulta_duracao_minutos',
        'teleconsulta_video_provider',
        'descricao_institucional',
        'foto_capa',
        'logotipo',
        'status',
        'suspenso_ate',
        'motivo_suspensao',
        'bloqueado_permanente',
        'plano_ativo',
        'plano_expira_em',
        'verificado_em',
        'aprovado_por',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'atendimento_24h' => 'boolean',
        'aceita_seguro' => 'boolean',
        'teleconsulta_ativa' => 'boolean',
        'teleconsulta_preco' => 'float',
        'teleconsulta_duracao_minutos' => 'integer',
        'verificado_em' => 'datetime',
        'suspenso_ate' => 'datetime',
        'bloqueado_permanente' => 'boolean',
        'plano_expira_em' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'aprovado_por');
    }

    public function specialists()
    {
        return $this->hasMany(Specialist::class);
    }

    public function bloodStocks()
    {
        return $this->hasMany(BloodStock::class);
    }

    public function donationRequests()
    {
        return $this->hasMany(DonationRequest::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function teleconsultations()
    {
        return $this->hasMany(Teleconsultation::class);
    }

    public function activityLogs()
    {
        return $this->hasMany(HospitalActivityLog::class);
    }

    public function donationHistories()
    {
        return $this->hasMany(DonationHistory::class);
    }

    public function prescriptions()
    {
        return $this->hasMany(Prescription::class);
    }

    public function pharmacies()
    {
        return $this->hasMany(HospitalPharmacy::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function isApproved(): bool
    {
        if ($this->status !== 'aprovado') {
            return false;
        }

        if ($this->bloqueado_permanente) {
            return false;
        }

        if ($this->suspenso_ate && $this->suspenso_ate->isFuture()) {
            return false;
        }

        return true;
    }
}
