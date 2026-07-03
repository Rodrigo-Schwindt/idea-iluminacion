<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormaPago extends Model
{
    protected $table = 'formas_pago';
    
    protected $fillable = [
        'carrito_content_id',
        'title',
        'desc',
        'valor',
        'orden',
        'visible'
    ];

    protected $casts = [
        'visible' => 'boolean',
        'valor' => 'float'
    ];

    public function carritoContent()
    {
        return $this->belongsTo(CarritoContent::class, 'carrito_content_id');
    }
}