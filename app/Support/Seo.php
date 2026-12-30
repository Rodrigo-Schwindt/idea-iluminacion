<?php

namespace App\Support;

use Illuminate\Support\Str;

class Seo
{
    public static function texto(?string $html, int $limite = 160): string
    {
        $texto = preg_replace('#<(br|/p|/div|/li|/h[1-6]|/td)\b[^>]*>#i', ' ', (string) $html);
        $texto = html_entity_decode(strip_tags($texto), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $texto = trim(preg_replace('/\s+/u', ' ', $texto));

        return Str::limit($texto, $limite, '…');
    }

    public static function indexable(): bool
    {
        return in_array(request()->getHost(), ['ideailuminacion.com.ar', 'www.ideailuminacion.com.ar'], true);
    }
}
