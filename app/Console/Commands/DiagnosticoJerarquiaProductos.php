<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Support\ProductHierarchy;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;

class DiagnosticoJerarquiaProductos extends Command
{
    protected $signature = 'pimcore:diagnostico-jerarquia
                            {--familia= : Limita el detalle a una familia}';

    protected $description = 'Compara la jerarquía guardada (is_abuelo / abuelo_folder) contra la que corresponde según Pimcore';

    public function handle(): int
    {
        foreach (['abuelo_folder', 'is_abuelo'] as $columna) {
            if (! Schema::hasColumn('products', $columna)) {
                $this->error("❌ Falta la columna products.{$columna}. Corré: php artisan migrate");

                return self::FAILURE;
            }
        }

        $productos = Product::withoutGlobalScopes()
            ->get();

        $entries = $productos->map(fn ($p) => [
            'fullpath' => data_get($p->pimcore_data, 'fullpath'),
            'code' => $p->code,
        ])->all();

        $jerarquia = new ProductHierarchy($entries);

        $this->table(['Estado guardado', 'Cantidad'], [
            ['Productos', $productos->count()],
            ['is_abuelo = 1 (filas)', $productos->where('is_abuelo', true)->count()],
            ['abuelo_folder cargado', $productos->whereNotNull('abuelo_folder')->count()],
            ['Abuelos que corresponden (rutas)', $jerarquia->totalAbuelos()],
            ['Ocultos por jerarquía', Schema::hasColumn('products', 'oculto_por_jerarquia') ? $productos->where('oculto_por_jerarquia', true)->count() : '-'],
        ]);

        $this->revisarCodigoDesplegado();
        $this->revisarGrilla($productos);
        $this->revisarRamasCortadas($productos);
        $this->revisarDuplicados($productos);
        $this->revisarEnRacha();

        if ($productos->where('is_abuelo', true)->isEmpty() && $jerarquia->totalAbuelos() > 0) {
            $this->error('❌ No hay ningún abuelo marcado pero deberían existir '.$jerarquia->totalAbuelos().'.');
            $this->warn('   Corré: php artisan pimcore:recalcular-jerarquia');

            return self::FAILURE;
        }

        $malAbuelo = collect();
        $malFolder = collect();

        foreach ($productos as $p) {
            $fullpath = data_get($p->pimcore_data, 'fullpath');
            $esperadoAbuelo = $jerarquia->esAbuelo($fullpath);
            $folderEsperado = ProductHierarchy::productFolder($fullpath, $p->codigo_agrupa);
            $esperadoFolder = $jerarquia->abueloFolder($folderEsperado);

            if ((bool) $p->is_abuelo !== $esperadoAbuelo) {
                $malAbuelo->push([$p, $esperadoAbuelo ? 'debería ser abuelo' : 'NO debería ser abuelo']);
            }

            if (ProductHierarchy::normalizar($p->abuelo_folder) !== $esperadoFolder) {
                $malFolder->push([$p, $esperadoFolder]);
            }
        }

        $familia = $this->option('familia');

        $this->newLine();

        if ($malAbuelo->isEmpty() && $malFolder->isEmpty()) {
            $this->info('✅ La jerarquía guardada coincide con la de Pimcore. No hay nada que corregir.');
        } else {
            $this->error(sprintf(
                '❌ Desincronizado: %d con is_abuelo incorrecto, %d con abuelo_folder incorrecto.',
                $malAbuelo->count(),
                $malFolder->count()
            ));
            $this->warn('   Corré: php artisan pimcore:recalcular-jerarquia');

            $mostrar = fn ($col, $titulo, $fmt) => $col
                ->filter(fn ($fila) => ! $familia || $fila[0]->family_name === $familia)
                ->take(30)
                ->each(function ($fila) use ($fmt) {
                    $this->line($fmt($fila));
                })
                ->whenNotEmpty(fn () => $this->newLine());

            if ($malAbuelo->isNotEmpty()) {
                $this->newLine();
                $this->line('--- is_abuelo incorrecto ---');
                $mostrar($malAbuelo, 'abuelo', fn ($f) => sprintf(
                    '  id=%-5s %-28s %s  [%s]',
                    $f[0]->id,
                    mb_strimwidth((string) $f[0]->display_title, 0, 28, ''),
                    data_get($f[0]->pimcore_data, 'fullpath'),
                    $f[1]
                ));
            }

            if ($malFolder->isNotEmpty()) {
                $this->line('--- abuelo_folder incorrecto ---');
                $mostrar($malFolder, 'folder', fn ($f) => sprintf(
                    '  id=%-5s %-28s guardado=%s esperado=%s',
                    $f[0]->id,
                    mb_strimwidth((string) $f[0]->display_title, 0, 28, ''),
                    $f[0]->abuelo_folder ?? 'null',
                    $f[1] ?? 'null'
                ));
            }
        }

        if ($familia) {
            $this->newLine();
            $this->line("--- detalle de la familia {$familia} (solo contenedores) ---");

            $productos
                ->where('family_name', $familia)
                ->filter(fn ($p) => ! ProductHierarchy::tieneCode($p->code))
                ->sortBy(fn ($p) => data_get($p->pimcore_data, 'fullpath'))
                ->each(fn ($p) => $this->line(sprintf(
                    '  id=%-5s activo=%-2s abuelo=%s abuelo_folder=%-46s %s',
                    $p->id,
                    $p->is_active ? 'sí' : 'no',
                    $p->is_abuelo ? 'SÍ' : 'no',
                    $p->abuelo_folder ?? 'null',
                    data_get($p->pimcore_data, 'fullpath')
                )));
        }

        return self::SUCCESS;
    }

    private function revisarCodigoDesplegado(): void
    {
        $this->newLine();
        $this->line('--- código desplegado ---');

        $chequeos = [
            'Product::scopeRaices()' => method_exists(Product::class, 'scopeRaices'),
            'Product::scopeAbuelos()' => method_exists(Product::class, 'scopeAbuelos'),
            'PageController usa ->raices()' => $this->archivoContiene(
                app_path('Http/Controllers/PageController.php'),
                '->raices()'
            ),
            'PageController agrupa por abuelo' => $this->archivoContiene(
                app_path('Http/Controllers/PageController.php'),
                'agruparPadresPorAbuelo'
            ),
            'Grilla usa first_child_id' => $this->archivoContiene(
                resource_path('views/partials/products-grid-content.blade.php'),
                'first_child_id ??'
            ),
        ];

        $falta = false;

        foreach ($chequeos as $etiqueta => $ok) {
            $this->line(sprintf('  %s %s', $ok ? '✅' : '❌', $etiqueta));
            $falta = $falta || ! $ok;
        }

        if ($falta) {
            $this->newLine();
            $this->error('❌ Falta subir código. Los datos pueden estar bien, pero la grilla sigue con el comportamiento viejo.');
        }
    }

    private function archivoContiene(string $ruta, string $aguja): bool
    {
        return is_file($ruta) && str_contains((string) file_get_contents($ruta), $aguja);
    }

    private function revisarGrilla($productos): void
    {
        $this->newLine();
        $this->line('--- qué mostraría la grilla ---');

        $activos = $productos->where('is_active', true);
        $padres = $activos->whereNull('codigo_agrupa');
        $raices = $padres->whereNull('abuelo_folder');
        $ocultos = $padres->whereNotNull('abuelo_folder');

        $this->line(sprintf('  con el código nuevo (raices):  %d tarjetas', $raices->count()));
        $this->line(sprintf('  con el código viejo (padres):  %d tarjetas', $padres->count()));
        $this->line(sprintf('  padres que deben quedar ocultos por tener abuelo: %d', $ocultos->count()));

        if ($ocultos->isNotEmpty()) {
            $this->line('  ejemplos de los que NO deberían verse:');
            $ocultos->take(5)->each(fn ($p) => $this->line(sprintf(
                '    %-30s (abuelo: %s)',
                mb_strimwidth((string) $p->display_title, 0, 30, ''),
                $p->abuelo_folder
            )));
        }
    }

    private function revisarDuplicados($productos): void
    {
        $visible = $this->comoSeVe($productos);

        $dups = $productos
            ->groupBy(fn ($p) => (string) data_get($p->pimcore_data, 'fullpath'))
            ->filter(fn ($g, $fp) => $fp !== '' && $g->count() > 1);

        if ($dups->isEmpty()) {
            return;
        }

        $conflictivos = $dups->filter(fn ($g) => $g->filter($visible)->count() > 1);
        $resueltos = $dups->count() - $conflictivos->count();

        $this->newLine();

        if ($resueltos > 0) {
            $this->line(sprintf(
                '  %d rutas de Pimcore tienen más de una fila, pero solo una publicada: ya está resuelto.',
                $resueltos
            ));
        }

        if ($conflictivos->isEmpty()) {
            return;
        }

        $this->warn(sprintf('⚠️  %d rutas tienen DOS filas publicadas a la vez:', $conflictivos->count()));

        $conflictivos->take(10)->each(function ($grupo, $fp) {
            $this->line('  '.$fp);
            $grupo->each(fn ($p) => $this->line(sprintf(
                '     id=%-5s pim=%-7s activo=%-2s missing=%s',
                $p->id,
                $p->pimcore_id,
                $p->is_active ? 'sí' : 'no',
                $p->pimcore_missing_at ? 'sí' : 'no'
            )));
        });

        $this->warn('   Corré: php artisan pimcore:desactivar-huerfanos');
    }

    private function revisarEnRacha(): void
    {
        if (! Schema::hasColumn('products', 'pimcore_missing_count')) {
            return;
        }

        $enRacha = \App\Support\ProductOrphans::enRacha()->get();

        if ($enRacha->isEmpty()) {
            return;
        }

        $this->newLine();
        $this->line(sprintf(
            '  %d productos faltaron en la última corrida de Pimcore pero siguen publicados (esperando la racha):',
            $enRacha->count()
        ));

        $enRacha->take(10)->each(fn ($p) => $this->line(sprintf(
            '     racha=%d  %-30s %s',
            $p->pimcore_missing_count,
            mb_strimwidth((string) $p->display_title, 0, 30, ''),
            data_get($p->pimcore_data, 'fullpath')
        )));
    }

    private function comoSeVe($productos): callable
    {
        $categoriasActivas = \App\Models\ProductCategory::where('is_active', true)->pluck('id')->flip();

        return fn ($p) => $p->is_active
            && (is_null($p->product_category_id) || $categoriasActivas->has($p->product_category_id));
    }

    private function revisarRamasCortadas($productos): void
    {
        $categoriasActivas = \App\Models\ProductCategory::where('is_active', true)->pluck('id')->flip();
        $visible = $this->comoSeVe($productos);

        $foldersVisibles = $productos->filter($visible)->pluck('product_folder')->filter()->flip();

        $cortadas = $productos
            ->filter($visible)
            ->whereNull('codigo_agrupa')
            ->whereNotNull('abuelo_folder')
            ->groupBy('abuelo_folder')
            ->reject(fn ($grupo, $folder) => $foldersVisibles->has($folder));

        if ($cortadas->isEmpty()) {
            return;
        }

        $this->newLine();
        $this->warn(sprintf('⚠️  %d ramas cortadas: hay padres publicados cuyo abuelo NO se ve.', $cortadas->count()));
        $this->line('   Esos padres quedan ocultos (el abuelo es la puerta de entrada). Si querés que se vean,');
        $this->line('   hay que publicar el abuelo o revisar por qué desapareció de Pimcore.');
        $this->newLine();

        $porFolder = $productos->keyBy('product_folder');

        $cortadas->take(15)->each(function ($grupo, $folder) use ($porFolder, $categoriasActivas) {
            $abuelo = $porFolder->get($folder);

            $motivo = match (true) {
                is_null($abuelo) => 'no existe en la base',
                ! $abuelo->is_active => 'is_active = 0'.($abuelo->pimcore_missing_at ? ' (huérfano de Pimcore)' : ' (desactivado a mano)'),
                ! is_null($abuelo->product_category_id) && ! $categoriasActivas->has($abuelo->product_category_id) => 'su familia está inactiva',
                default => 'motivo desconocido',
            };

            $this->line(sprintf('  %s', $folder));
            $this->line(sprintf('     abuelo: %s  →  %s', $abuelo ? 'id='.$abuelo->id : '—', $motivo));
            $this->line(sprintf('     padres que quedan ocultos: %d (%s)', $grupo->count(), $grupo->take(3)->map(fn ($p) => $p->display_title)->implode(', ')));
        });
    }
}
