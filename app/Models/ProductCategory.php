<?php
// app/Models/ProductCategory.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductCategory extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'template',
        'category_banner',
        'category_title',
        'category_description',
        'custom_title',
        'custom_description',
        'custom_description1',
        'custom_description2',
        'custom_image',
        'custom_image_position',
        'custom_url',
        'custom_imageca1',
        'custom_imageca2',
        'custom_imageca3',
        'custom_imageca4',
        'custom_imageca5',
        'custom_imageca6',
        'custom_imageca7',
        'custom_imageca8',
        'custom_imageca9',
        'custom_imageca1_position',
        'custom_imageca2_position',
        'custom_imageca3_position',
        'custom_imageca4_position',
        'custom_imageca5_position',
        'custom_imageca6_position',
        'custom_imageca7_position',
        'custom_imageca8_position',
        'custom_imageca9_position',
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
        'custom1_image_position',
        'custom1_url',
        'custom2_title',
        'custom2_description',
        'custom2_image',
        'custom2_image_position',
        'custom2_url',
        'custom3_title',
        'custom3_description',
        'custom3_image',
        'custom3_image_position',
        'custom4_image',
        'custom4_image_position',
        'custom5_image',
        'custom5_image_position',
        'download',
        'download2',
        'download3',
        'download4',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'template'  => 'integer',
    ];

    public function products()
    {
        return $this->hasMany(Product::class);
    }
    public function contents()
{
    return $this->belongsToMany(Content::class);
}

public function scopeWithProductCount($query)
{
    return $query->withCount('products');
}

public function getSections(): array
{
    return match($this->template) {
        1 => [ // XENIA y similares
            'category_banner' => true,
            'downloads' => false,
            'custom_fields' => false,
            'custom_carousel' => false,
            'custom1_carousel' => true,
            'custom1' => true,
            'custom2' => true,
            'custom3' => false,
            'buddy1' => false,
            'buddy2' => false,
            'buddy3' => false,
            'custom4_image' => false,
            'custom5_image' => true,
        ],
        2 => [ // FREDO y similares
            'category_banner' => true,
            'downloads' => false,
            'custom_fields' => true, 
            'custom_carousel' => true,  
            'custom_description2' => false,
            'custom1' => false,     
            'custom2' => true,
            'custom3' => false,
            'buddy1' => false,
            'buddy2' => false,
            'buddy3' => false,
            'custom4_image' => true,
            'custom5_image' => false,
        ],
        3 => [ // ABO y similars
            'category_banner' => true,
            'downloads' => false,
            'custom_fields' => true,
            'custom_carousel' => true,  
            'custom_description2' => false,
            'custom1' => true,
            'custom2' => false,
            'custom3' => false,
            'buddy1' => false,
            'buddy2' => false,
            'buddy3' => false,
            'custom4_image' => false,
            'custom5_image' => true,
        ],
        4 => [ // BUDDY y simi
            'category_banner' => true,
            'downloads' => false,
            'custom_fields' => true,
            'custom_carousel' => true,
            'custom_description2' => false,
            'custom1' => false,
            'custom2' => true,
            'custom3' => false,
            'buddy' => true,
            'buddy2' => true,
            'buddy3' => true,
            'custom4_image' => true,
            'custom5_image' => false,
        ],
        5 => [ // WIPI y simi
            'category_banner' => true,
            'downloads' => false,
            'custom_fields' => true,
            'custom_carousel' => true,  
            'custom1' => false,
            'custom2' => true,
            'custom3' => true,
            'buddy1' => false,
            'buddy2' => false,
            'buddy3' => false,
            'custom4_image' => true,
            'custom5_image' => false,
        ],
        default => [],
    };
}
}