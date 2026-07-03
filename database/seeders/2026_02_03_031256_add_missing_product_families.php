<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        $families = [
            'ADEL', 'ADU', 'ALDOR', 'ALEO', 'ANTUK', 'ASTER 2', 'ATEGO', 'ATTIS', 
            'AUREL', 'AWA 2.0', 'BACO', 'BERILO', 'BETON', 'BLOOM', 'BOJ', 'BOMBU', 
            'BONWE', 'CADIO', 'CADIO 2.0', 'CAMIL', 'CANALINA', 'CARIS', 'CELIO', 
            'CHARO', 'COCO', 'CROLL', 'CROLL 2.0', 'CUARO', 'DOMINIS', 'DUORO', 
            'ECIO', 'ENTO', 'EQUI', 'FEDRO', 'FEDRO 2.0', 'FINLO 1.2', 'FLESI', 
            'FLURI', 'FRIDA', 'FROG', 'GILERO', 'GOGO', 'GOPO', 'HAN', 'HEKA', 
            'HILUS', 'ITES', 'KALU 2.0', 'KAUS', 'KOZMO', 'KUBRIE', 'LALU', 
            'LALU E', 'LAUSI', 'LINO', 'LLAO', 'LOOP', 'LULA', 'LUNO', 'MADO', 
            'MAHE', 'MAXTOR', 'MERLIN', 'MORU', 'NELL', 'NESU', 'NILE', 'OBA', 
            'OLAF', 'PEIJO', 'PILO', 'PLANAR', 'PLU', 'RASH', 'ROCCO', 'RODDA', 
            'ROMEL', 'SHHH', 'SPIN', 'SUD', 'TATU', 'TAULO', 'TEBO', 'TEBO MINI', 
            'TIRSIO', 'TRIBO', 'TUEL', 'TYR', 'URO', 'VIZU', 'WEIL', 'ZENIT', 'ZOCO'
        ];

        $data = [];
        foreach ($families as $family) {
            // Verificar que no exista ya
            $exists = DB::table('product_categories')->where('name', $family)->exists();
            
            if (!$exists) {
                $data[] = [
                    'name' => $family,
                    'slug' => Str::slug($family),
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        if (!empty($data)) {
            DB::table('product_categories')->insert($data);
        }
    }

    public function down(): void
    {
        $families = [
            'ADEL', 'ADU', 'ALDOR', 'ALEO', 'ANTUK', 'ASTER 2', 'ATEGO', 'ATTIS', 
            'AUREL', 'AWA 2.0', 'BACO', 'BERILO', 'BETON', 'BLOOM', 'BOJ', 'BOMBU', 
            'BONWE', 'CADIO', 'CADIO 2.0', 'CAMIL', 'CANALINA', 'CARIS', 'CELIO', 
            'CHARO', 'COCO', 'CROLL', 'CROLL 2.0', 'CUARO', 'DOMINIS', 'DUORO', 
            'ECIO', 'ENTO', 'EQUI', 'FEDRO', 'FEDRO 2.0', 'FINLO 1.2', 'FLESI', 
            'FLURI', 'FRIDA', 'FROG', 'GILERO', 'GOGO', 'GOPO', 'HAN', 'HEKA', 
            'HILUS', 'ITES', 'KALU 2.0', 'KAUS', 'KOZMO', 'KUBRIE', 'LALU', 
            'LALU E', 'LAUSI', 'LINO', 'LLAO', 'LOOP', 'LULA', 'LUNO', 'MADO', 
            'MAHE', 'MAXTOR', 'MERLIN', 'MORU', 'NELL', 'NESU', 'NILE', 'OBA', 
            'OLAF', 'PEIJO', 'PILO', 'PLANAR', 'PLU', 'RASH', 'ROCCO', 'RODDA', 
            'ROMEL', 'SHHH', 'SPIN', 'SUD', 'TATU', 'TAULO', 'TEBO', 'TEBO MINI', 
            'TIRSIO', 'TRIBO', 'TUEL', 'TYR', 'URO', 'VIZU', 'WEIL', 'ZENIT', 'ZOCO'
        ];

        DB::table('product_categories')->whereIn('name', $families)->delete();
    }
};