<?php

namespace App\Support;

class Media
{
    public static function url(?string $path): string
    {
        if (blank($path)) {
            return '';
        }

        $path = str_replace('\\', '/', trim($path));

        if (preg_match('#^(https?:)?//#i', $path) || str_starts_with($path, 'data:')) {
            return $path;
        }

        $segments = array_map('rawurlencode', explode('/', ltrim($path, '/')));

        return asset(implode('/', $segments));
    }

    public static function backgroundStyle(?string $path): string
    {
        if (blank($path) || self::isVideo($path)) {
            return '';
        }

        return "background-image: url('" . self::url($path) . "');";
    }

    public static function isVideo(?string $path): bool
    {
        if (blank($path)) {
            return false;
        }

        $extension = strtolower(pathinfo(str_replace('\\', '/', $path), PATHINFO_EXTENSION));

        return in_array($extension, [
            'mp4', 'm4v', 'mov', 'qt', 'webm', 'ogv', 'ogg', 'avi', 'mkv', 'flv', 'f4v',
            'wmv', 'asf', 'mpg', 'mpeg', 'mpe', 'm2v', 'ts', 'mts', 'm2ts', '3gp', '3g2',
            'divx', 'vob', 'rm', 'rmvb', 'mxf', 'dv',
        ], true);
    }
}
