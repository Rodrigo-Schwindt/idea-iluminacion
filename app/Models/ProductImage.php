<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    protected $fillable = [
        'product_id',
        'pimcore_image_id',
        'image_url',
        'filename',
        'order',
        'type',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}