<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Local extends Model
{
    use HasFactory;

    protected $fillable = [
        'pais',
        'provincia',
        'ciudad',
        'codigo_postal',
        'nombre',
        'direccion',
        'latitud',
        'mail',
        'insta',
        'web',
        'longitud',
        'telefono',
        'tipo'
    ];
}
