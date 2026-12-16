<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductCategory;
use App\Services\PimcoreGraphQLService;
use App\Support\ProductHierarchy;
use App\Support\OcultamientoJerarquico;
use App\Support\ProductOrphans;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class SyncPimcoreProducts extends Command
{
    protected $signature = 'pimcore:sync-products 
                            {--force : Fuerza la actualización de todos los productos}
                            {--sin-limpieza : No desactiva los productos que ya no existen en Pimcore}';

    protected $description = 'Sincroniza productos desde Pimcore GraphQL API';

    public function handle(PimcoreGraphQLService $pimcoreService): int
    {
        $this->info('🔄 Iniciando sincronización con Pimcore... ('.now('America/Argentina/Buenos_Aires')->format('d/m/Y H:i:s').')');

        try {
            $products = $pimcoreService->getAllProducts();
            
            if (empty($products)) {
                $this->error('❌ No se obtuvieron productos de Pimcore');
                return self::FAILURE;
            }

            $this->info("📦 Se encontraron " . count($products) . " productos");

            $jerarquia = new ProductHierarchy(array_map(fn($edge) => $edge['node'] ?? [], $products));
            $idsEnFeed = array_flip(array_map(fn($edge) => (string) ($edge['node']['id'] ?? ''), $products));
            $reasignados = 0;
            $familiasPorCarpeta = 0;
            $agrupaHeredados = 0;

            $agrupaPorCarpeta = [];
            foreach ($products as $edge) {
                $nodo = $edge['node'] ?? [];
                $carpeta = ProductHierarchy::rutaPadre($nodo['fullpath'] ?? null);

                if ($carpeta !== null && !empty($nodo['code']) && !empty($nodo['codigoAgrupa'])) {
                    $agrupaPorCarpeta[$carpeta] ??= $nodo['codigoAgrupa'];
                }
            }

            $this->info("🏛️  Abuelos detectados: " . $jerarquia->totalAbuelos());

            $familiasOcultasNuevas = $this->crearFamiliasDeCarpetas($pimcoreService);

            if ($familiasOcultasNuevas) {
                $this->info('📁 Familias nuevas creadas ocultas (carpetas de Pimcore sin familia en el admin): ' . implode(', ', $familiasOcultasNuevas));
            }

            $bar = $this->output->isDecorated()
                ? $this->output->createProgressBar(count($products))
                : new \Symfony\Component\Console\Helper\ProgressBar(new \Symfony\Component\Console\Output\NullOutput(), count($products));
            $bar->start();

            $created = 0;
            $updated = 0;
            $errors = 0;
            $categoriesCreated = 0;
            $padres = 0;
            $abuelos = 0;
            $variantes = 0;
            $inspirationalImagesFound = 0;
            $documentsFound = 0;

            foreach ($products as $edge) {
                $nodeData = $edge['node'];
                
                try {
                    $categoryId = null;
                    $pimcoreFamilyName = $nodeData['family'][0]['name'] ?? null;

                    if ($pimcoreFamilyName) {
                        $category = ProductCategory::firstOrCreate(
                            ['name' => $pimcoreFamilyName],
                            [
                                'slug' => Str::slug($pimcoreFamilyName),
                                'is_active' => true,
                            ]
                        );

                        if ($category->wasRecentlyCreated) {
                            $categoriesCreated++;
                        }

                        $categoryId = $category->id;
                    } else {
                        $carpetaFamilia = urldecode(explode('/', trim($nodeData['fullpath'] ?? '', '/'))[2] ?? '');
                        $categoriaPorCarpeta = $carpetaFamilia !== ''
                            ? ProductCategory::where('name', $carpetaFamilia)->first()
                            : null;

                        if ($categoriaPorCarpeta) {
                            $pimcoreFamilyName = $categoriaPorCarpeta->name;
                            $categoryId = $categoriaPorCarpeta->id;
                            $familiasPorCarpeta++;
                        }
                    }

                    $imageUrl = null;
                    $imageFilename = null;
                    
                    if (isset($nodeData['productImage']['fullpath'])) {
                        $imageUrl = $pimcoreService->buildImageUrl($nodeData['productImage']['fullpath']);
                        $imageFilename = $nodeData['productImage']['filename'] ?? null;
                    }

                    $codigoAgrupa = $nodeData['codigoAgrupa'] ?? null;

                    if ($codigoAgrupa === null && !empty($nodeData['code'])) {
                        $carpetaArticulo = ProductHierarchy::rutaPadre($nodeData['fullpath'] ?? null);
                        $codigoAgrupa = $agrupaPorCarpeta[$carpetaArticulo]
                            ?? 'sin-agrupa-'.substr(md5((string) $carpetaArticulo), 0, 10);
                        $agrupaHeredados++;
                    }

                    $fullpath = $nodeData['fullpath'] ?? null;
                    $productFolder = null;
                    if ($fullpath) {
                        if ($codigoAgrupa !== null) {
                            $lastSlash = strrpos($fullpath, '/');
                            $productFolder = $lastSlash !== false ? substr($fullpath, 0, $lastSlash) : $fullpath;
                        } else {
                            $productFolder = $fullpath;
                        }
                    }

                    $isAbuelo = $jerarquia->esAbuelo($fullpath);
                    $abueloFolder = $jerarquia->abueloFolder($productFolder);
                    $esPadre = is_null($codigoAgrupa) && !$isAbuelo;

                    $inspirationalImageUrl = is_null($codigoAgrupa)
                        ? $pimcoreService->getContextGalleryImage($nodeData['contextGallery'] ?? null)
                        : null;
                    $documents = ['catalog_url' => null, 'cad_url' => null, 'photometric_url' => null];

                    if ($inspirationalImageUrl) {
                        $inspirationalImagesFound++;
                    }

                    if ($isAbuelo) {
                        $abuelos++;
                    } elseif ($esPadre) {
                        $padres++;

                        $fullpathParts = explode('/', trim($fullpath ?? '', '/'));
                        $decodedFamily = urldecode($fullpathParts[2] ?? '');
                        $decodedProductFolder = urldecode(ProductHierarchy::nombreHoja($productFolder) ?? '');

                        if ($decodedFamily && $decodedProductFolder) {
                            $documents = $pimcoreService->getProductDocuments($decodedFamily, $decodedProductFolder);

                            if ($documents['catalog_url'] || $documents['cad_url'] || $documents['photometric_url']) {
                                $documentsFound++;
                            }
                        }
                    } else {
                        $variantes++;
                    }

                    $productData = [
                        'code' => $nodeData['code'],
                        'key' => $nodeData['key'] ?? null,
                        'name' => $nodeData['name'] ?? null,
                        'price' => $nodeData['price'] ?? null,
                        'category' => $nodeData['category'] ?? null,
                        'brand' => $nodeData['brand'] ?? null,
                        'codigo_agrupa' => $codigoAgrupa,
                        ...($categoryId !== null ? ['product_category_id' => $categoryId] : []),
                        'family_name' => $pimcoreFamilyName,
                        'product_folder' => $productFolder,
                        'abuelo_folder' => $abueloFolder,
                        'is_abuelo' => $isAbuelo,
                        'dim_value' => $nodeData['dimValue'][0]['name'] ?? null,
                        'driver_format' => $nodeData['driverFormat'][0]['name'] ?? null,
                        'pimcore_image_url' => $imageUrl,
                        'pimcore_image_filename' => $imageFilename,
                        ...($inspirationalImageUrl !== null ? ['inspirational_image_url' => $inspirationalImageUrl] : []),
                        'pimcore_data' => $nodeData,
                        'last_sync_at' => now(),
                    ];

                    if ($esPadre) {
                        $productData['catalog_url'] = $documents['catalog_url'];
                        $productData['cad_url'] = $documents['cad_url'];
                        $productData['photometric_url'] = $documents['photometric_url'];
                    }

                    $existente = Product::withoutGlobalScopes()->where('pimcore_id', $nodeData['id'])->exists();

                    if (!$existente && !empty($nodeData['code'])) {
                        $mismoCodigo = Product::withoutGlobalScopes()->where('code', $nodeData['code'])->first();

                        if ($mismoCodigo && !isset($idsEnFeed[(string) $mismoCodigo->pimcore_id])) {
                            $mismoCodigo->update(['pimcore_id' => $nodeData['id']]);
                            $reasignados++;
                        }
                    }

                    $product = Product::withoutGlobalScopes()->updateOrCreate(
                        ['pimcore_id' => $nodeData['id']],
                        $productData
                    );

                    $this->syncProductGallery($product, $nodeData['contextGallery'] ?? null, $pimcoreService);

                    if ($product->wasRecentlyCreated) {
                        $created++;
                    } else {
                        $updated++;
                    }

                } catch (\Exception $e) {
                    $errors++;
                    $this->error("\n❌ Error con producto {$nodeData['code']}: " . $e->getMessage());
                }

                $bar->advance();
            }

            $bar->finish();

            $this->newLine(2);

            $limpieza = null;

            if (!$this->option('sin-limpieza')) {
                $limpieza = ProductOrphans::sincronizar(
                    array_map(fn($edge) => $edge['node']['id'] ?? null, $products),
                    (bool) $this->option('force'),
                    null,
                    fn(array $ids) => $pimcoreService->estadoPublicacion($ids)
                );

                if ($limpieza['abortado']) {
                    $this->warn(sprintf(
                        '⚠️  Limpieza omitida: Pimcore devolvió %d productos y la base tiene %d. Revisá la conexión o volvé a correr con --force.',
                        $limpieza['vivos'],
                        $limpieza['total_base']
                    ));
                } else {
                    $this->info(sprintf(
                        '🧹 Bajados ahora: %d (%d despublicados, %d eliminados en Pimcore) | %d reactivados | %d sin confirmar (racha)',
                        $limpieza['desactivados'],
                        $limpieza['despublicados'],
                        $limpieza['eliminados'],
                        $limpieza['reactivados'],
                        $limpieza['en_racha']
                    ));
                }
            }

            $cascada = OcultamientoJerarquico::aplicar();

            $this->info(sprintf(
                '🌳 Jerarquía: %d ocultados por tener un abuelo/padre inactivo, %d restaurados (%d ocultos en total)',
                $cascada['ocultados'],
                $cascada['restaurados'],
                $cascada['ocultos_total']
            ));

            $this->info('✅ Sincronización completada ('.now('America/Argentina/Buenos_Aires')->format('d/m/Y H:i:s').'):');
            $this->table(
                ['Acción', 'Cantidad'],
                [
                    ['Productos Creados', $created],
                    ['Productos Actualizados', $updated],
                    ['  reasignados (mismo código, id nuevo en Pimcore)', $reasignados],
                    ['Productos Abuelo', $abuelos],
                    ['Productos Padre', $padres],
                    ['Variantes', $variantes],
                    ['Imágenes Inspiracionales (contextGallery)', $inspirationalImagesFound],
                    ['Docs Pimcore Encontrados', $documentsFound],
                    ['Familias Creadas', $categoriesCreated],
                    ['  familias nuevas por carpeta (creadas ocultas)', count($familiasOcultasNuevas)],
                    ['  familia tomada de la carpeta (sin familia en Pimcore)', $familiasPorCarpeta],
                    ['  articulos sin codigoAgrupa (tomado de sus hermanos)', $agrupaHeredados],
                    ['Bajados (despublicados/eliminados)', $limpieza['desactivados'] ?? 0],
                    ['Reactivados', $limpieza['reactivados'] ?? 0],
                    ['Ocultos por jerarquía', $cascada['ocultos_total']],
                    ['Errores', $errors],
                    ['Total', count($products)],
                ]
            );

            return self::SUCCESS;

        } catch (\Exception $e) {
            $this->error('❌ Error general: ' . $e->getMessage());
            return self::FAILURE;
        }
    }

    private function crearFamiliasDeCarpetas(PimcoreGraphQLService $pimcoreService): array
    {
        $creadas = [];

        foreach ($pimcoreService->getCarpetasDeFamilias() as $carpeta) {
            if (ProductCategory::where('name', $carpeta)->exists()) {
                continue;
            }

            $base = Str::slug($carpeta) ?: 'familia';
            $slug = $base;
            $sufijo = 2;

            while (ProductCategory::where('slug', $slug)->exists()) {
                $slug = $base . '-' . $sufijo++;
            }

            ProductCategory::create([
                'name' => $carpeta,
                'slug' => $slug,
                'is_active' => false,
            ]);

            $creadas[] = $carpeta;
        }

        return $creadas;
    }

    private function syncProductGallery(Product $product, ?array $contextGallery, PimcoreGraphQLService $pimcoreService): void
    {
        if (!$contextGallery) {
            $product->galleryImages()->delete();
            return;
        }

        $pimcoreImageIds = [];
        
        foreach ($contextGallery as $index => $galleryItem) {
            if (!isset($galleryItem['image'])) {
                continue;
            }

            $imageData = $galleryItem['image'];
            $imageUrl = $pimcoreService->buildImageUrl($imageData['fullpath']);
            $pimcoreImageId = $imageData['id'];
            
            $pimcoreImageIds[] = $pimcoreImageId;

            ProductImage::updateOrCreate(
                [
                    'product_id' => $product->id,
                    'pimcore_image_id' => $pimcoreImageId,
                ],
                [
                    'image_url' => $imageUrl,
                    'filename' => $imageData['filename'] ?? null,
                    'order' => $index,
                    'type' => 'gallery',
                ]
            );
        }

        $product->galleryImages()
            ->whereNotIn('pimcore_image_id', $pimcoreImageIds)
            ->delete();
    }
}
