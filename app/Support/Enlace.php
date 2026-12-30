<?php

namespace App\Support;

class Enlace
{
    public static function web(?string $direccion): string
    {
        $direccion = trim((string) $direccion);

        if ($direccion === '' || preg_match('#^(https?:)?//#i', $direccion) || preg_match('#^(mailto|tel):#i', $direccion)) {
            return $direccion;
        }

        return 'https://' . ltrim($direccion, '/');
    }

    public static function instagram(?string $usuario): string
    {
        $usuario = trim((string) $usuario);

        if (preg_match('#instagram\.com#i', $usuario)) {
            return self::web($usuario);
        }

        return 'https://www.instagram.com/' . ltrim($usuario, '@/');
    }
}
