<?php

namespace App\Support;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ImagenFicha
{
    private const CARPETA = 'app/ficha-cache';

    private const VIGENCIA = 604800;

    public static function preparar(?string $url, int $maxAncho, int $maxAlto): ?array
    {
        if (! $url) {
            return null;
        }

        $archivo = self::archivoCache($url, $maxAncho, $maxAlto);

        if (! $archivo) {
            return null;
        }

        return self::comoDataUri($archivo, $maxAncho, $maxAlto);
    }

    public static function logoNegro(string $ruta, int $maxAncho, int $maxAlto): ?array
    {
        if (! is_file($ruta)) {
            return null;
        }

        $archivo = storage_path(self::CARPETA.'/logo-negro-'.md5_file($ruta).'.png');

        if (! is_file($archivo)) {
            $imagen = @imagecreatefrompng($ruta);

            if (! $imagen) {
                return null;
            }

            imagealphablending($imagen, false);
            imagesavealpha($imagen, true);
            imagefilter($imagen, IMG_FILTER_BRIGHTNESS, -255);
            self::asegurarCarpeta();
            imagepng($imagen, $archivo, 6);
        }

        return self::comoDataUri($archivo, $maxAncho, $maxAlto);
    }

    private static function archivoCache(string $url, int $maxAncho, int $maxAlto): ?string
    {
        $base = storage_path(self::CARPETA.'/'.md5($url.'|'.$maxAncho.'|'.$maxAlto));

        foreach (['.jpg', '.png'] as $extension) {
            if (is_file($base.$extension) && filemtime($base.$extension) > time() - self::VIGENCIA) {
                return $base.$extension;
            }
        }

        $contenido = self::obtenerContenido($url);

        if (! $contenido) {
            return null;
        }

        $original = @imagecreatefromstring($contenido);

        if (! $original) {
            return null;
        }

        $ancho = imagesx($original);
        $alto = imagesy($original);
        $escala = min(1, ($maxAncho * 2) / $ancho, ($maxAlto * 2) / $alto);
        $nuevoAncho = max(1, (int) round($ancho * $escala));
        $nuevoAlto = max(1, (int) round($alto * $escala));

        $esJpeg = str_starts_with($contenido, "\xFF\xD8\xFF");
        $destino = imagecreatetruecolor($nuevoAncho, $nuevoAlto);

        if ($esJpeg) {
            imagefill($destino, 0, 0, imagecolorallocate($destino, 255, 255, 255));
        } else {
            imagealphablending($destino, false);
            imagesavealpha($destino, true);
            imagefill($destino, 0, 0, imagecolorallocatealpha($destino, 255, 255, 255, 127));
        }

        imagecopyresampled($destino, $original, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $ancho, $alto);
        self::asegurarCarpeta();

        if ($esJpeg) {
            imagejpeg($destino, $base.'.jpg', 85);

            return $base.'.jpg';
        }

        imagepng($destino, $base.'.png', 6);

        return $base.'.png';
    }

    private static function obtenerContenido(string $url): ?string
    {
        if (str_starts_with($url, 'data:')) {
            $contenido = base64_decode(substr($url, strpos($url, ',') + 1), true);

            return $contenido ?: null;
        }

        try {
            $respuesta = Http::timeout(20)->get($url);
        } catch (\Throwable $e) {
            Log::warning('Ficha técnica: no se pudo descargar la imagen', ['url' => $url, 'error' => $e->getMessage()]);

            return null;
        }

        return $respuesta->successful() ? $respuesta->body() : null;
    }

    private static function comoDataUri(string $archivo, int $maxAncho, int $maxAlto): ?array
    {
        $info = @getimagesize($archivo);

        if (! $info) {
            return null;
        }

        $escala = min($maxAncho / $info[0], $maxAlto / $info[1]);

        return [
            'src' => 'data:'.$info['mime'].';base64,'.base64_encode(file_get_contents($archivo)),
            'ancho' => max(1, (int) floor($info[0] * $escala)),
            'alto' => max(1, (int) floor($info[1] * $escala)),
        ];
    }

    private static function asegurarCarpeta(): void
    {
        $directorio = storage_path(self::CARPETA);

        if (! is_dir($directorio)) {
            mkdir($directorio, 0755, true);
        }
    }
}
