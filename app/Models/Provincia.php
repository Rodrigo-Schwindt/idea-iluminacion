<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Provincia extends Model
{
    protected $fillable = [
        'nombre',
        'codigo',
        'latitud',
        'longitud',
        'capital'
    ];
    
    protected $casts = [
        'latitud' => 'float',
        'longitud' => 'float'
    ];
}
