<?php

namespace App\Services;

class EmailTemplateService
{
    public function payload(
        string $title,
        string $bodyText,
        ?string $buttonText = null,
        ?string $buttonUrl = null,
        ?string $code = null
    ): array {
        return [
            'title' => $title,
            'bodyText' => $bodyText,
            'buttonText' => $buttonText,
            'buttonUrl' => $buttonUrl,
            'code' => $code,
            'sentAt' => now()->format('d/m/Y H:i'),
        ];
    }
}
