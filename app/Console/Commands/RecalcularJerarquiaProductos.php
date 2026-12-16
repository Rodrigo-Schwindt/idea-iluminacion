<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Support\OcultamientoJerarquico;
use App\Support\ProductHierarchy;
use Illuminate\Console\Command;

class RecalcularJerarquiaProductos extends Command
{
    protected $signature = 'pimcore:recalcular-jerarquia';

    protected $description = 'Recalcula abuelo_folder e is_abuelo de los productos ya sincronizados';

    public function handle(): int
    {
        $entries = Product::withoutGlobalScopes()
            ->get(['id', 'code', 'codigo_agrupa', 'product_folder', 'pimcore_data'])
            ->map(fn ($product) => [
                'id' => $product->id,
                'code' => $product->code,
                'fullpath' => data_get($product->pimcore_data, 'fullpath'),
                'product_folder' => ProductHierarchy::productFolder(
                    data_get($product->pimcore_data, 'fullpath'),
                    $product->codigo_agrupa
                ),
            ]);

        if ($entries->isEmpty()) {
            $this->error('No hay productos para procesar');

            return self::FAILURE;
        }

        $jerarquia = new ProductHierarchy($entries->all());

        $abueloIds = [];
        $idsPorAbueloFolder = [];

        foreach ($entries as $entry) {
            if ($jerarquia->esAbuelo($entry['fullpath'])) {
                $abueloIds[] = $entry['id'];
            }

            $abueloFolder = $jerarquia->abueloFolder($entry['product_folder']);

            if ($abueloFolder !== null) {
                $idsPorAbueloFolder[$abueloFolder][] = $entry['id'];
            }
        }

        Product::withoutGlobalScopes()->getQuery()->update([
            'is_abuelo' => false,
            'abuelo_folder' => null,
        ]);

        foreach (array_chunk($abueloIds, 500) as $chunk) {
            Product::withoutGlobalScopes()->whereIn('id', $chunk)->update(['is_abuelo' => true]);
        }

        $conAbuelo = 0;

        foreach ($idsPorAbueloFolder as $abueloFolder => $ids) {
            foreach (array_chunk($ids, 500) as $chunk) {
                Product::withoutGlobalScopes()->whereIn('id', $chunk)->update(['abuelo_folder' => $abueloFolder]);
            }

            $conAbuelo += count($ids);
        }

        $this->table(
            ['Acción', 'Cantidad'],
            [
                ['Productos revisados', $entries->count()],
                ['Abuelos', count($abueloIds)],
                ['Productos con abuelo', $conAbuelo],
            ]
        );

        $cascada = OcultamientoJerarquico::aplicar();

        $this->info(sprintf(
            '🌳 Jerarquía: %d ocultados, %d restaurados (%d ocultos en total)',
            $cascada['ocultados'],
            $cascada['restaurados'],
            $cascada['ocultos_total']
        ));

        return self::SUCCESS;
    }
}
