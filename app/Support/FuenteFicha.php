<?php

namespace App\Support;

use Dompdf\Dompdf;

class FuenteFicha
{
    private const PESOS = [
        'Light' => 300,
        'Regular' => 400,
        'SemiBold' => 600,
        'Bold' => 700,
    ];

    public static function registrar(Dompdf $dompdf): bool
    {
        $carpeta = resource_path('fonts/poppins');
        $destino = storage_path('fonts');

        if (!is_dir($destino)) {
            @mkdir($destino, 0755, true);
        }

        foreach (self::PESOS as $variante => $peso) {
            if (!is_file("{$carpeta}/Poppins-{$variante}.ttf")) {
                return false;
            }
        }

        if (!is_writable($destino)) {
            return false;
        }

        $metricas = $dompdf->getFontMetrics();

        foreach (self::PESOS as $variante => $peso) {
            $estilo = ['family' => 'Poppins', 'weight' => $peso, 'style' => 'normal'];

            if (!$metricas->registerFont($estilo, "{$carpeta}/Poppins-{$variante}.ttf")) {
                return false;
            }
        }

        foreach ($metricas->getFontFamilies()['poppins'] ?? [] as $ruta) {
            self::normalizarAltura($destino . '/' . basename($ruta));
        }

        return true;
    }

    private static function normalizarAltura(string $ruta): void
    {
        $archivo = $ruta . '.ufm';

        if (!is_file($archivo)) {
            return;
        }

        $contenido = file_get_contents($archivo);
        $normalizado = preg_replace(
            ['/^Ascender\s+\S+/m', '/^Descender\s+\S+/m', '/^FontHeightOffset\s+\S+/m'],
            ['Ascender 718', 'Descender -207', 'FontHeightOffset 0'],
            $contenido
        );

        if ($normalizado === $contenido) {
            return;
        }

        file_put_contents($archivo, $normalizado, LOCK_EX);

        if (is_file($archivo . '.json')) {
            unlink($archivo . '.json');
        }
    }
}
