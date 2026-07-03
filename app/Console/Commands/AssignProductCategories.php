<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Console\Command;

class AssignProductCategories extends Command
{
    protected $signature = 'products:assign-categories {--reset : Resetear todas las categorías}';
    protected $description = 'Asigna categorías a productos basándose en el nombre';

    public function handle()
    {
        if ($this->option('reset')) {
            Product::withoutGlobalScopes()->update(['product_category_id' => null]);
            $this->info('✓ Categorías reseteadas');
        }

        $this->info('🔄 Asignando categorías a productos...');

        $categories = ProductCategory::all();
        $stats = [
            'total' => Product::withoutGlobalScopes()->count(),
            'assigned' => 0,
            'unassigned' => 0,
        ];

        foreach ($categories as $category) {

            $count = 0;


            Product::withoutGlobalScopes()->where(function($query) use ($category) {
                $query->where('name', 'like', "%{$category->name}%")
                      ->orWhere('code', 'like', "%{$category->name}%")
                      ->orWhere('key', 'like', "%{$category->name}%")
                      ->orWhereRaw("JSON_UNQUOTE(JSON_EXTRACT(pimcore_data, '$.fullpath')) LIKE ?", ["%{$category->name}%"]);
            })
            ->whereNull('product_category_id')
            ->chunk(100, function($products) use ($category, &$count) {
                foreach ($products as $product) {
                    $product->update(['product_category_id' => $category->id]);
                    $count++;
                }
            });

            $stats['assigned'] += $count;
            $this->info("  ✓ {$category->name}: {$count} productos");
        }

        $fredoCategory = ProductCategory::where('slug', 'fredo')->first();
        if ($fredoCategory) {
            $unassignedCount = Product::withoutGlobalScopes()->whereNull('product_category_id')
                ->update(['product_category_id' => $fredoCategory->id]);

            $stats['assigned'] += $unassignedCount;
            $this->warn("  ⚠ FREDO (por defecto): {$unassignedCount} productos sin categoría específica");
        }

        $stats['unassigned'] = Product::withoutGlobalScopes()->whereNull('product_category_id')->count();

        $this->newLine();
        $this->info("✅ Resumen:");
        $this->table(
            ['Métrica', 'Cantidad'],
            [
                ['Total productos', $stats['total']],
                ['Asignados', $stats['assigned']],
                ['Sin asignar', $stats['unassigned']],
            ]
        );

        return self::SUCCESS;
    }
}