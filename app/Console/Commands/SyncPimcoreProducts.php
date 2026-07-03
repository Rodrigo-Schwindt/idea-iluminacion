<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductCategory;
use App\Services\PimcoreGraphQLService;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class SyncPimcoreProducts extends Command
{
    protected $signature = 'pimcore:sync-products 
                            {--force : Fuerza la actualización de todos los productos}';

    protected $description = 'Sincroniza productos desde Pimcore GraphQL API';

    public function handle(PimcoreGraphQLService $pimcoreService): int
    {
        $this->info('🔄 Iniciando sincronización con Pimcore...');

        try {
            $products = $pimcoreService->getAllProducts();
            
            if (empty($products)) {
                $this->error('❌ No se obtuvieron productos de Pimcore');
                return self::FAILURE;
            }

            $this->info("📦 Se encontraron " . count($products) . " productos");

            $bar = $this->output->createProgressBar(count($products));
            $bar->start();

            $created = 0;
            $updated = 0;
            $errors = 0;
            $categoriesCreated = 0;
            $padres = 0;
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
                    }

                    $imageUrl = null;
                    $imageFilename = null;
                    
                    if (isset($nodeData['productImage']['fullpath'])) {
                        $imageUrl = $pimcoreService->buildImageUrl($nodeData['productImage']['fullpath']);
                        $imageFilename = $nodeData['productImage']['filename'] ?? null;
                    }

                    $codigoAgrupa = $nodeData['codigoAgrupa'] ?? null;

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

                    $inspirationalImageUrl = null;
                    $documents = ['catalog_url' => null, 'cad_url' => null, 'photometric_url' => null];

                    if (is_null($codigoAgrupa)) {
                        $padres++;

                        $fullpathParts = explode('/', trim($nodeData['fullpath'] ?? '', '/'));
                        $decodedFamily = urldecode($fullpathParts[2] ?? '');
                        $decodedProductFolder = urldecode($fullpathParts[3] ?? '');

                        if ($decodedFamily && $decodedProductFolder) {
                            $documents = $pimcoreService->getProductDocuments($decodedFamily, $decodedProductFolder);

                            if ($documents['catalog_url'] || $documents['cad_url'] || $documents['photometric_url']) {
                                $documentsFound++;
                            }
                        }

                        if ($decodedFamily && $decodedProductFolder) {
                            $inspirationalImageUrl = $pimcoreService->getInspirationalImage($decodedFamily, $decodedProductFolder);

                            if ($inspirationalImageUrl) {
                                $inspirationalImagesFound++;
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
                        'family_name' => $nodeData['family'][0]['name'] ?? null,
                        'product_folder' => $productFolder,
                        'dim_value' => $nodeData['dimValue'][0]['name'] ?? null,
                        'driver_format' => $nodeData['driverFormat'][0]['name'] ?? null,
                        'pimcore_image_url' => $imageUrl,
                        'pimcore_image_filename' => $imageFilename,
                        'inspirational_image_url' => $inspirationalImageUrl,
                        'pimcore_data' => $nodeData,
                        'last_sync_at' => now(),
                    ];

                    if (is_null($codigoAgrupa)) {
                        $productData['catalog_url'] = $documents['catalog_url'];
                        $productData['cad_url'] = $documents['cad_url'];
                        $productData['photometric_url'] = $documents['photometric_url'];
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
            $this->info("✅ Sincronización completada:");
            $this->table(
                ['Acción', 'Cantidad'],
                [
                    ['Productos Creados', $created],
                    ['Productos Actualizados', $updated],
                    ['Productos Padre', $padres],
                    ['Variantes', $variantes],
                    ['Imágenes Inspiracionales', $inspirationalImagesFound],
                    ['Docs Pimcore Encontrados', $documentsFound],
                    ['Familias Creadas', $categoriesCreated],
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
