<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarritoContent extends Model
{
    protected $table = 'carrito_content';
    
    protected $fillable = [
        'description',
        'description2'
    ];

    public function entregas()
    {
        return $this->hasMany(Entrega::class, 'carrito_content_id')->orderBy('orden');
    }

    public function formasPago()
    {
        return $this->hasMany(FormaPago::class, 'carrito_content_id')->orderBy('orden');
    }
}