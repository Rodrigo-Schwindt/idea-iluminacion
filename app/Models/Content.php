<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Content extends Model
{
    protected $fillable = [
        'section_id',
        'content1',
        'content2',
        'content3',
        'content4',
        'content5',
        'content6',
        'content7',
        'title1',
        'title2',
        'title3',
        'title4',
        'title5',
        'title6',
        'title7',
        'wssp',
        'img1',
        'img2',
        'img3',
        'img4',
        'icon',
        'order',
        'proyecto_id',
        'tipo',
    ];

    public function products()
    {
        return $this->belongsToMany(Product::class);
    }
    
    public function productCategories()
    {
        return $this->belongsToMany(ProductCategory::class);
    }

    // NUEVA RELACIÓN
    public function clientes()
    {
        return $this->belongsToMany(Cliente::class, 'cliente_content')
            ->withTimestamps();
    }
}