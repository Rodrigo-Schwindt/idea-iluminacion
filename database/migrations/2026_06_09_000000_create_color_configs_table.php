<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('color_configs', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('hex', 20)->default('#CCCCCC');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        $colors = [
            ['name' => 'Blanco',             'hex' => '#FFFFFF'],
            ['name' => 'Blanco Mate',        'hex' => '#FFFFFF'],
            ['name' => 'Blanco Texturado',   'hex' => '#F5F5F5'],
            ['name' => 'Negro',              'hex' => '#111111'],
            ['name' => 'Negro Mate',         'hex' => '#1A1A1A'],
            ['name' => 'Negro Texturado',    'hex' => '#2C2C2C'],
            ['name' => 'Gris',               'hex' => '#9E9E9E'],
            ['name' => 'Gris Grafito',       'hex' => '#5F6368'],
            ['name' => 'Acero Inoxidable',   'hex' => '#BFC5C9'],
            ['name' => 'Anodizado Natural',  'hex' => '#B8B9B3'],
            ['name' => 'Cromo',              'hex' => '#C0C0C0'],
            ['name' => 'Niquel Mate',        'hex' => '#A8A39B'],
            ['name' => 'Brass',              'hex' => '#C7A54B'],
            ['name' => 'Bronce',             'hex' => '#8C7853'],
            ['name' => 'Copper',             'hex' => '#B87333'],
            ['name' => 'Cobre',              'hex' => '#B87333'],
            ['name' => 'Rus',                'hex' => '#973939'],
            ['name' => 'Sand',               'hex' => '#D8C3A5'],
        ];

        foreach ($colors as $i => $color) {
            DB::table('color_configs')->insert([
                'name'       => $color['name'],
                'hex'        => $color['hex'],
                'sort_order' => ($i + 1) * 10,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('color_configs');
    }
};
