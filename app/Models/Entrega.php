<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Entrega extends Model
{
    protected $fillable = [
        'carrito_content_id',
        'title',
        'costo',
        'orden',
        'visible'
    ];

    protected $casts = [
        'visible' => 'boolean'
    ];

    public function carritoContent()
    {
        return $this->belongsTo(CarritoContent::class, 'carrito_content_id');
    }
}