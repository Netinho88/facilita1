<?php

namespace App\Services;

use App\Models\FacilitaVida\AdminActionLog;
use App\Models\User;

class AdminMonitoringService
{
    public function log(
        User $admin,
        string $modulo,
        string $acao,
        ?string $entidade = null,
        ?int $entidadeId = null,
        ?string $descricao = null,
        array $meta = []
    ): AdminActionLog {
        return AdminActionLog::create([
            'admin_id' => $admin->id,
            'modulo' => $modulo,
            'acao' => $acao,
            'entidade' => $entidade,
            'entidade_id' => $entidadeId,
            'descricao' => $descricao,
            'meta' => $meta ?: null,
        ]);
    }
}
