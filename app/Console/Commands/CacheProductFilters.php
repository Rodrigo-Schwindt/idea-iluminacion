<?php

namespace App\Console\Commands;

use App\Models\Product;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class CacheProductFilters extends Command
{
    protected $signature = 'products:cache-filters';
    protected $description = 'Cachea los filtros de productos';

    public function handle()
    {
        $filters = [
            'uso' => [],
            'aplicaciones' => [],
            'temperaturas' => [],
            'ip' => [],
        ];

        $products = Product::where('is_active', true)->get();

        foreach ($products as $product) {
            $data = $product->pimcore_data;

            if (isset($data['use']) && !in_array($data['use'], $filters['uso'])) {
                $filters['uso'][] = $data['use'];
            }

            if ($product->category && !in_array($product->category, $filters['aplicaciones'])) {
                $filters['aplicaciones'][] = $product->category;
            }

            if (isset($data['colorK']) && !in_array($data['colorK'], $filters['temperaturas'])) {
                $filters['temperaturas'][] = $data['colorK'];
            }

            if (isset($data['ipValue']) && !in_array($data['ipValue'], $filters['ip'])) {
                $filters['ip'][] = $data['ipValue'];
            }
        }

        sort($filters['uso']);
        sort($filters['aplicaciones']);
        sort($filters['temperaturas']);
        sort($filters['ip']);

        Cache::put('product_filters', $filters, 3600);

        $this->info('✅ Filtros cacheados correctamente');
    }
}