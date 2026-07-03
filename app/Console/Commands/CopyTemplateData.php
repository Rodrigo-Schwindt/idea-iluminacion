<?php

namespace App\Console\Commands;

use App\Models\ProductCategory;
use Illuminate\Console\Command;

class CopyTemplateData extends Command
{
    protected $signature = 'categories:copy-template-data';
    protected $description = 'Copia los datos de categorías maestras a todas las que comparten el mismo template';

    public function handle(): int
    {
        $this->info('🔄 Copiando datos de templates...');

        $masterCategories = [
            1 => 'XENIA',
            2 => 'FREDO',
            3 => 'ABO',
            4 => 'BUDDY',
            5 => 'WIPI',
        ];

        $fieldsToExclude = ['id', 'name', 'slug', 'template', 'created_at', 'updated_at'];
        
        $totalCopied = 0;

        foreach ($masterCategories as $template => $masterName) {
            $master = ProductCategory::where('name', $masterName)->first();
            
            if (!$master) {
                $this->warn("⚠️  No se encontró la categoría maestra: {$masterName}");
                continue;
            }

            $this->info("📋 Copiando datos de {$masterName} (Template {$template})...");

            $categories = ProductCategory::where('template', $template)
                ->where('id', '!=', $master->id)
                ->get();

            if ($categories->isEmpty()) {
                $this->comment("   Sin categorías para copiar");
                continue;
            }

            $dataToCopy = [];
            foreach ($master->getAttributes() as $key => $value) {
                if (!in_array($key, $fieldsToExclude)) {
                    $dataToCopy[$key] = $value;
                }
            }

            foreach ($categories as $category) {
                $category->update($dataToCopy);
                $totalCopied++;
            }

            $this->info("   ✅ Copiado a {$categories->count()} categorías");
        }

        $this->info("🎉 Total de categorías actualizadas: {$totalCopied}");

        return self::SUCCESS;
    }
}