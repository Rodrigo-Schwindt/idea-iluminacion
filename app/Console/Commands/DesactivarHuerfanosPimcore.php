<?php

namespace App\Console\Commands;

use App\Services\PimcoreGraphQLService;
use App\Support\OcultamientoJerarquico;
use App\Support\ProductOrphans;
use Illuminate\Console\Command;

class DesactivarHuerfanosPimcore extends Command
{
    protected $signature = 'pimcore:desactivar-huerfanos
                            {--dry-run : Solo lista los huérfanos, sin modificar la base}
                            {--force : Desactiva aunque Pimcore devuelva muchos menos productos de lo esperado}
                            {--rachas= : Corridas seguidas que un producto debe faltar antes de desactivarse (default 3, 1 = al toque)}';

    protected $description = 'Desactiva los productos que ya no existen en Pimcore y reactiva los que volvieron';

    public function handle(PimcoreGraphQLService $pimcoreService): int
    {
        $this->info('🔄 Consultando Pimcore...');

        $edges = $pimcoreService->getAllProducts();
        $idsVivos = array_map(fn ($edge) => $edge['node']['id'] ?? null, $edges);

        $this->info('📦 Pimcore devolvió '.count($idsVivos).' productos');

        if ($this->option('dry-run')) {
            $vivos = array_flip(array_map('strval', $idsVivos));

            $huerfanos = \App\Models\Product::withoutGlobalScopes()
                ->get(['id', 'pimcore_id', 'code', 'name', 'key', 'custom_title', 'is_active', 'pimcore_data'])
                ->reject(fn ($p) => isset($vivos[(string) $p->pimcore_id]));

            $this->warn("\n🔍 Huérfanos detectados: ".$huerfanos->count().' (no se modificó nada)');

            $huerfanos->take(50)->each(fn ($p) => $this->line(sprintf(
                '  id=%-5s pim=%-7s activo=%-2s %-36s %s',
                $p->id,
                $p->pimcore_id,
                $p->is_active ? 'sí' : 'no',
                mb_strimwidth((string) $p->display_title, 0, 36, ''),
                data_get($p->pimcore_data, 'fullpath')
            )));

            if ($huerfanos->count() > 50) {
                $this->line('  ... y '.($huerfanos->count() - 50).' más');
            }

            return self::SUCCESS;
        }

        $resultado = ProductOrphans::sincronizar(
            $idsVivos,
            (bool) $this->option('force'),
            $this->option('rachas') !== null ? (int) $this->option('rachas') : null,
            fn (array $ids) => $pimcoreService->estadoPublicacion($ids)
        );

        if ($resultado['abortado']) {
            $this->error(sprintf(
                '⚠️  Abortado: Pimcore devolvió %d productos y la base tiene %d. Si la baja es real, volvé a correr con --force.',
                $resultado['vivos'],
                $resultado['total_base']
            ));

            return self::FAILURE;
        }

        $this->table(
            ['Acción', 'Cantidad'],
            [
                ['Productos en la base', $resultado['total_base']],
                ['Vivos en Pimcore', $resultado['vivos']],
                ['Huérfanos totales', $resultado['huerfanos']],
                ['  ya estaban desactivados', $resultado['ya_desactivados']],
                ['  esperando (racha < '.$resultado['racha_minima'].')', $resultado['en_racha']],
                ['Bajados ahora', $resultado['desactivados']],
                ['  despublicados en Pimcore', $resultado['despublicados']],
                ['  eliminados en Pimcore', $resultado['eliminados']],
                ['  publicados que no vinieron en el feed', $resultado['publicados_fuera_del_feed']],
                ['Reactivados', $resultado['reactivados']],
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
