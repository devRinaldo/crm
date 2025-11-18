<?php

namespace App\Services;

class WhatsAppLinkGenerator
{
    public static function build(string $phone, string $message, array $defaults = []): string
    {
        $normalized = preg_replace('/\D+/', '', $phone);

        if (isset($defaults['country_code']) && !str_starts_with($normalized, $defaults['country_code'])) {
            $normalized = $defaults['country_code'] . ($defaults['default_area_code'] ?? '') . $normalized;
        }

        $text = urlencode($message);
        return 'https://api.whatsapp.com/send?phone=' . $normalized . '&text=' . $text;
    }
}
