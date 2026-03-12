<?php

namespace App\Notifications;

use App\Services\EmailTemplateService;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class CustomResetPasswordNotification extends ResetPassword
{
    public function toMail($notifiable): MailMessage
    {
        $url = url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));

        $payload = app(EmailTemplateService::class)->payload(
            'Recuperacao de Senha',
            'Recebemos uma solicitacao para redefinir sua senha. Use o botao abaixo para continuar.',
            'Redefinir Senha',
            $url
        );

        return (new MailMessage)
            ->subject('Recuperacao de Senha - Facilita')
            ->view('emails.security', $payload);
    }
}

