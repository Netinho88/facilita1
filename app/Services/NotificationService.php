<?php

namespace App\Services;

use App\Models\User;

class NotificationService
{
    public function notifyInternal(User $user, string $titulo, string $mensagem, array $meta = []): void
    {
        // Estrutura base para notificacao interna.
        // Futuro: persistir em tabela dedicada e integrar UI.
    }

    public function queueSms(User $user, string $mensagem): void
    {
        // Estrutura base para futuro canal SMS.
    }

    public function queuePush(User $user, string $titulo, string $mensagem, array $meta = []): void
    {
        // Estrutura base para futuro canal push.
    }
}
