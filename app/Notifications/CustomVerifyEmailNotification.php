<?php

namespace App\Notifications;

use App\Services\EmailTemplateService;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;

class CustomVerifyEmailNotification extends VerifyEmail
{
    public function toMail($notifiable): MailMessage
    {
        $verificationUrl = $this->verificationUrl($notifiable);
        $payload = app(EmailTemplateService::class)->payload(
            'Confirmacao de Email',
            'Confirme seu email para ativar recursos de seguranca e acesso completo.',
            'Confirmar Email',
            $verificationUrl
        );

        return (new MailMessage)
            ->subject('Confirmacao de Email - Facilita')
            ->view('emails.security', $payload);
    }
}

