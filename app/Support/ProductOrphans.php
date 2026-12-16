<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Support\Facades\DB;

class ProductOrphans
{
    public const UMBRAL_SEGURIDAD = 0.8;

    public const RACHA_MINIMA = 3;

    public static function sincronizar(
        array $pimcoreIdsVivos,
        bool $force = false,
        ?int $rachaMinima = null,
        ?callable $verificador = null
    ): array {
        $rachaMinima = max(1, $rachaMinima ?? self::RACHA_MINIMA);
        $vivos = array_flip(array_map('strval', $pimcoreIdsVivos));

        $registros = Product::withoutGlobalScopes()
            ->get(['id', 'pimcore_id', 'is_active', 'pimcore_missing_at', 'pimcore_missing_count']);

        $resultado = [
            'abortado' => false,
            'racha_minima' => $rachaMinima,
            'total_base' => $registros->count(),
            'vivos' => count($vivos),
            'huerfanos' => 0,
            'desactivados' => 0,
            'despublicados' => 0,
            'eliminados' => 0,
            'publicados_fuera_del_feed' => 0,
            'reactivados' => 0,
            'en_racha' => 0,
            'ya_desactivados' => 0,
        ];

        if (! $force && $registros->count() > 0 && count($vivos) < $registros->count() * self::UMBRAL_SEGURIDAD) {
            $resultado['abortado'] = true;

            return $resultado;
        }

        $aReactivar = [];
        $aResetear = [];
        $candidatos = [];

        foreach ($registros as $registro) {
            if (isset($vivos[(string) $registro->pimcore_id])) {
                if (! is_null($registro->pimcore_missing_at)) {
                    $aReactivar[] = $registro->id;
                } elseif ((int) $registro->pimcore_missing_count > 0) {
                    $aResetear[] = $registro->id;
                }

                continue;
            }

            $resultado['huerfanos']++;

            if (! is_null($registro->pimcore_missing_at)) {
                $resultado['ya_desactivados']++;

                continue;
            }

            $candidatos[] = $registro;
        }

        $estados = $verificador && $candidatos
            ? $verificador(array_map(fn ($registro) => $registro->pimcore_id, $candidatos))
            : [];

        $aDesactivar = [];
        $aIncrementar = [];

        foreach ($candidatos as $registro) {
            $estado = $estados[(string) $registro->pimcore_id] ?? null;

            if ($estado === 'despublicado' || $estado === 'eliminado') {
                $aDesactivar[] = $registro->id;
                $resultado[$estado === 'despublicado' ? 'despublicados' : 'eliminados']++;

                continue;
            }

            if ($estado === 'publicado') {
                $resultado['huerfanos']--;
                $resultado['publicados_fuera_del_feed']++;

                if ((int) $registro->pimcore_missing_count > 0) {
                    $aResetear[] = $registro->id;
                }

                continue;
            }

            if ((int) $registro->pimcore_missing_count + 1 >= $rachaMinima) {
                $aDesactivar[] = $registro->id;
            } else {
                $aIncrementar[] = $registro->id;
                $resultado['en_racha']++;
            }
        }

        foreach (array_chunk($aDesactivar, 500) as $chunk) {
            Product::withoutGlobalScopes()->whereIn('id', $chunk)->update([
                'is_active' => false,
                'oculto_por_jerarquia' => false,
                'pimcore_missing_at' => now(),
                'pimcore_missing_count' => DB::raw('pimcore_missing_count + 1'),
            ]);

            $resultado['desactivados'] += count($chunk);
        }

        foreach (array_chunk($aIncrementar, 500) as $chunk) {
            Product::withoutGlobalScopes()->whereIn('id', $chunk)->update([
                'pimcore_missing_count' => DB::raw('pimcore_missing_count + 1'),
            ]);
        }

        foreach (array_chunk($aReactivar, 500) as $chunk) {
            Product::withoutGlobalScopes()->whereIn('id', $chunk)->update([
                'is_active' => true,
                'pimcore_missing_at' => null,
                'pimcore_missing_count' => 0,
            ]);

            $resultado['reactivados'] += count($chunk);
        }

        foreach (array_chunk($aResetear, 500) as $chunk) {
            Product::withoutGlobalScopes()->whereIn('id', $chunk)->update([
                'pimcore_missing_count' => 0,
            ]);
        }

        return $resultado;
    }

    public static function huerfanos()
    {
        return Product::withoutGlobalScopes()->whereNotNull('pimcore_missing_at');
    }

    public static function enRacha()
    {
        return Product::withoutGlobalScopes()
            ->whereNull('pimcore_missing_at')
            ->where('pimcore_missing_count', '>', 0);
    }
}
