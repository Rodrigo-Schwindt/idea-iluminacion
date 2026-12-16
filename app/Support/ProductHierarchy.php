<?php

namespace App\Support;

class ProductHierarchy
{
    private array $contenedores = [];

    private array $abuelos = [];

    public function __construct(array $entries)
    {
        foreach ($entries as $entry) {
            $fullpath = self::normalizar($entry['fullpath'] ?? null);

            if ($fullpath === null || self::tieneCode($entry['code'] ?? null)) {
                continue;
            }

            $this->contenedores[$fullpath] = true;
        }

        foreach (array_keys($this->contenedores) as $path) {
            $padre = self::rutaPadre($path);

            if ($padre !== null && isset($this->contenedores[$padre])) {
                $this->abuelos[$padre] = true;
            }
        }
    }

    public static function tieneCode($code): bool
    {
        return $code !== null && trim((string) $code) !== '';
    }

    public function esAbuelo(?string $fullpath): bool
    {
        $fullpath = self::normalizar($fullpath);

        return $fullpath !== null && isset($this->abuelos[$fullpath]);
    }

    public static function productFolder(?string $fullpath, $codigoAgrupa): ?string
    {
        $fullpath = self::normalizar($fullpath);

        if ($fullpath === null) {
            return null;
        }

        return is_null($codigoAgrupa) ? $fullpath : (self::rutaPadre($fullpath) ?? $fullpath);
    }

    public function abueloFolder(?string $productFolder): ?string
    {
        $padre = self::rutaPadre(self::normalizar($productFolder));

        return ($padre !== null && isset($this->abuelos[$padre])) ? $padre : null;
    }

    public function totalAbuelos(): int
    {
        return count($this->abuelos);
    }

    public static function normalizar(?string $path): ?string
    {
        if ($path === null) {
            return null;
        }

        $path = rtrim(trim($path), '/');

        return $path === '' ? null : $path;
    }

    public static function rutaPadre(?string $path): ?string
    {
        $path = self::normalizar($path);

        if ($path === null) {
            return null;
        }

        $pos = strrpos($path, '/');

        if ($pos === false || $pos === 0) {
            return null;
        }

        return substr($path, 0, $pos);
    }

    public static function nombreHoja(?string $path): ?string
    {
        $path = self::normalizar($path);

        if ($path === null) {
            return null;
        }

        $pos = strrpos($path, '/');

        return $pos === false ? $path : substr($path, $pos + 1);
    }
}
