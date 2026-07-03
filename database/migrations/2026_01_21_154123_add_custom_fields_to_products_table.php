<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('category_banner')->nullable()->after('brand');
            $table->string('category_title')->nullable()->after('category_banner');
            $table->text('category_description')->nullable()->after('category_title');

            $table->text('custom_description1')->nullable()->after('custom_description');
            $table->text('custom_description2')->nullable()->after('custom_description1');

            $table->string('buddy_title')->nullable()->after('custom_image');
            $table->string('buddy_image')->nullable()->after('buddy_title');
            $table->string('buddy_image2')->nullable()->after('buddy_image');
            $table->string('buddy_title2')->nullable()->after('buddy_image2');
            $table->text('buddy_description')->nullable()->after('buddy_title2');

            $table->string('buddy2_title')->nullable()->after('buddy_description');
            $table->string('buddy2_image')->nullable()->after('buddy2_title');
            $table->string('buddy2_image2')->nullable()->after('buddy2_image');
            $table->string('buddy2_title2')->nullable()->after('buddy2_image2');
            $table->text('buddy2_description')->nullable()->after('buddy2_title2');

            $table->string('buddy3_title')->nullable()->after('buddy2_description');
            $table->string('buddy3_image')->nullable()->after('buddy3_title');
            $table->string('buddy3_image2')->nullable()->after('buddy3_image');
            $table->string('buddy3_title2')->nullable()->after('buddy3_image2');
            $table->text('buddy3_description')->nullable()->after('buddy3_title2');

            $table->string('custom1_title')->nullable()->after('buddy3_description');
            $table->text('custom1_description')->nullable()->after('custom1_title');
            $table->string('custom1_image')->nullable()->after('custom1_description');

            $table->string('download')->nullable()->after('custom1_image');
            $table->string('download2')->nullable()->after('download');
            $table->string('download3')->nullable()->after('download2');
            $table->string('download4')->nullable()->after('download3');

            $table->string('custom2_image')->nullable()->after('download4');
            $table->string('custom2_title')->nullable()->after('custom2_image');
            $table->text('custom2_description')->nullable()->after('custom2_title');

            $table->string('custom3_image')->nullable()->after('custom2_description');
            $table->string('custom3_title')->nullable()->after('custom3_image');
            $table->text('custom3_description')->nullable()->after('custom3_title');

            $table->string('custom4_image')->nullable()->after('custom3_description');
            $table->string('custom5_image')->nullable()->after('custom4_image');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'category_banner',
                'category_title',
                'category_description',
                'custom_description1',
                'custom_description2',
                'buddy_title',
                'buddy_image',
                'buddy_image2',
                'buddy_title2',
                'buddy_description',
                'buddy2_title',
                'buddy2_image',
                'buddy2_image2',
                'buddy2_title2',
                'buddy2_description',
                'buddy3_title',
                'buddy3_image',
                'buddy3_image2',
                'buddy3_title2',
                'buddy3_description',
                'custom1_title',
                'custom1_description',
                'custom1_image',
                'download',
                'download2',
                'download3',
                'download4',
                'custom2_image',
                'custom2_title',
                'custom2_description',
                'custom3_image',
                'custom3_title',
                'custom3_description',
                'custom4_image',
                'custom5_image',
            ]);
        });
    }
};