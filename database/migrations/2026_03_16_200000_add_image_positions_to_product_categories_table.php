<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_categories', function (Blueprint $table) {
            $table->string('custom_image_position')->nullable()->default('center')->after('custom_image');
            $table->string('custom1_image_position')->nullable()->default('center')->after('custom1_image');
            $table->string('custom2_image_position')->nullable()->default('center')->after('custom2_image');
            $table->string('custom3_image_position')->nullable()->default('center')->after('custom3_image');
            $table->string('custom4_image_position')->nullable()->default('center')->after('custom4_image');
            $table->string('custom5_image_position')->nullable()->default('center')->after('custom5_image');
            for ($i = 1; $i <= 9; $i++) {
                $table->string("custom_imageca{$i}_position")->nullable()->default('center')->after("custom_imageca{$i}");
            }
        });
    }

    public function down(): void
    {
        Schema::table('product_categories', function (Blueprint $table) {
            $columns = ['custom_image_position', 'custom1_image_position', 'custom2_image_position',
                        'custom3_image_position', 'custom4_image_position', 'custom5_image_position'];
            for ($i = 1; $i <= 9; $i++) {
                $columns[] = "custom_imageca{$i}_position";
            }
            $table->dropColumn($columns);
        });
    }
};
