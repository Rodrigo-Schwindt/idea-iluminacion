<?php

namespace App\Console\Commands;

use App\Models\ProductCategory;
use Illuminate\Console\Command;

class AssignCategoriesToTemplates extends Command
{
    protected $signature = 'categories:assign-templates';
    protected $description = 'Asigna templates a las categorías de productos';

    public function handle(): int
    {
        $this->info('🔄 Asignando templates a categorías...');

        $mapping = [
            // Template 1 - XENIA
            'XENIA' => 1,
            'TUEL' => 1,
            'LAUSI' => 1,
            'LALU E' => 1,
            'LALU' => 1,
            'KOZMO' => 1,
            'HILUS' => 1,
            'FEDRO 2.0' => 1,
            'FEDRO' => 1,
            'CROLL 2.0' => 1,
            'CROLL' => 1,
            'CADIO 2.0' => 1,
            'CADIO' => 1,
            'BOJ' => 1,
            
            // Template 2 - FREDO
            'FREDO' => 2,
            'URO' => 2,
            'TYR' => 2,
            'TIRSIO' => 2,
            'TEBO MINI' => 2,
            'TEBO' => 2,
            'TAULO' => 2,
            'SUD' => 2,
            'SPIN' => 2,
            'SHHH' => 2,
            'ROMEL' => 2,
            'RODDA' => 2,
            'ROCCO' => 2,
            'RASH' => 2,
            'PLU' => 2,
            'PLANAR' => 2,
            'PILO' => 2,
            'PEIJO' => 2,
            'OBA' => 2,
            'NILE' => 2,
            'NESU' => 2,
            'NELL' => 2,
            'MORU' => 2,
            'MERLIN' => 2,
            'MAXTOR' => 2,
            'MAHE' => 2,
            'MADO' => 2,
            'LUNO' => 2,
            'LULA' => 2,
            'LOOP' => 2,
            'LLAO' => 2,
            'LINO' => 2,
            'KAUS' => 2,
            'KALU 2.0' => 2,
            'ITES' => 2,
            'HEKA' => 2,
            'HAN' => 2,
            'GOPO' => 2,
            'GOGO' => 2,
            'GILERO' => 2,
            'FROG' => 2,
            'FRIDA' => 2,
            'FLURI' => 2,
            'FLESI' => 2,
            'FINLO 1.2' => 2,
            'EQUI' => 2,
            'ENTO' => 2,
            'ECIO' => 2,
            'DUORO' => 2,
            'DOMINIS' => 2,
            'CUARO' => 2,
            'CHARO' => 2,
            'CELIO' => 2,
            'CARIS' => 2,
            'CANALINA' => 2,
            'CAMIL' => 2,
            'BONWE' => 2,
            'BOMBU' => 2,
            'BLOOM' => 2,
            'BETON' => 2,
            'BERILO' => 2,
            'BACO' => 2,
            'AWA 2.0' => 2,
            'AUREL' => 2,
            'ATTIS' => 2,
            'ATEGO' => 2,
            'ASTER 2' => 2,
            'ANTUK' => 2,
            'ALEO' => 2,
            'ALDOR' => 2,
            'ADU' => 2,
            'ADEL' => 2,
            
            // Template 3 - ABO
            'ABO' => 3,
            'TRIBO' => 3,
            'TATU' => 3,
            'OLAF' => 3,
            'COCO' => 3,
            
            // Template 4 - BUDDY
            'BUDDY' => 4,
            
            // Template 5 - WIPI
            'WIPI' => 5,
            'ZOCO' => 5,
            'ZENIT' => 5,
            'VIZU' => 5,
        ];

        $updated = 0;
        $notFound = [];

        foreach ($mapping as $categoryName => $template) {
            $category = ProductCategory::where('name', $categoryName)->first();
            
            if ($category) {
                $category->update(['template' => $template]);
                $updated++;
            } else {
                $notFound[] = $categoryName;
            }
        }

        $this->info("✅ Templates asignados: {$updated}");
        
        if (!empty($notFound)) {
            $this->warn("⚠️  Categorías no encontradas: " . implode(', ', $notFound));
        }

        return self::SUCCESS;
    }
}