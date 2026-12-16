<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Support\Facades\DB;

class OcultamientoJerarquico
{
    public static function aplicar(): array
    {
        $productos = DB::table('products')
            ->select('id', 'is_active', 'oculto_por_jerarquia')
            ->selectRaw("JSON_UNQUOTE(JSON_EXTRACT(pimcore_data, '$.fullpath')) as fullpath")
            ->get();

        $ocultosDeRaiz = [];
        $rutasConFilaViva = [];

        foreach ($productos as $producto) {
            $ruta = ProductHierarchy::normalizar($producto->fullpath);

            if ($ruta === null) {
                continue;
            }

            if ($producto->is_active || $producto->oculto_por_jerarquia) {
                $rutasConFilaViva[$ruta] = true;
            } else {
                $ocultosDeRaiz[$ruta] = true;
            }
        }

        $ocultosDeRaiz = array_diff_key($ocultosDeRaiz, $rutasConFilaViva);

        $aOcultar = [];
        $aRestaurar = [];

        foreach ($productos as $producto) {
            $tieneAncestroOculto = self::tieneAncestroEn($producto->fullpath, $ocultosDeRaiz);

            if ($tieneAncestroOculto && $producto->is_active) {
                $aOcultar[] = $producto->id;
            } elseif (! $tieneAncestroOculto && $producto->oculto_por_jerarquia) {
                $aRestaurar[] = $producto->id;
            }
        }

        foreach (array_chunk($aOcultar, 500) as $chunk) {
            Product::withoutGlobalScopes()->whereIn('id', $chunk)->update([
                'is_active' => false,
                'oculto_por_jerarquia' => true,
            ]);
        }

        foreach (array_chunk($aRestaurar, 500) as $chunk) {
            Product::withoutGlobalScopes()->whereIn('id', $chunk)->update([
                'is_active' => true,
                'oculto_por_jerarquia' => false,
            ]);
        }

        return [
            'ocultados' => count($aOcultar),
            'restaurados' => count($aRestaurar),
            'ocultos_total' => Product::withoutGlobalScopes()->where('oculto_por_jerarquia', true)->count(),
        ];
    }

    public static function ancestroOculto(Product $producto): ?Product
    {
        $rutas = [];
        $ruta = ProductHierarchy::rutaPadre(data_get($producto->pimcore_data, 'fullpath'));

        while ($ruta !== null) {
            $rutas[] = $ruta;
            $ruta = ProductHierarchy::rutaPadre($ruta);
        }

        if (! $rutas) {
            return null;
        }

        $rutasConFilaViva = Product::withoutGlobalScopes()
            ->whereNull('codigo_agrupa')
            ->whereIn('product_folder', $rutas)
            ->where(fn ($q) => $q->where('is_active', true)->orWhere('oculto_por_jerarquia', true))
            ->pluck('product_folder')
            ->all();

        return Product::withoutGlobalScopes()
            ->whereNull('codigo_agrupa')
            ->whereIn('product_folder', array_diff($rutas, $rutasConFilaViva))
            ->where('is_active', false)
            ->where('oculto_por_jerarquia', false)
            ->orderByRaw('LENGTH(product_folder)')
            ->first();
    }

    private static function tieneAncestroEn(?string $fullpath, array $rutas): bool
    {
        $ruta = ProductHierarchy::rutaPadre($fullpath);

        while ($ruta !== null) {
            if (isset($rutas[$ruta])) {
                return true;
            }

            $ruta = ProductHierarchy::rutaPadre($ruta);
        }

        return false;
    }
}
