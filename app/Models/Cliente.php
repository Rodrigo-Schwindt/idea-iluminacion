<?php

namespace App\Models;

use Hash;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Cliente extends Authenticatable
{
    use Notifiable;
    protected $guard = 'cliente';

    protected $fillable = [
        'nombre','apellido','email','telefono','direccion','codigo_postal','rol_id','empresa','usuario','contrasena','terminos','novedades', 'status'
    ];

    protected $roles = [
        1 => 'Arquitecto/a',
        2 => 'Diseñador de Interiores',
        3 => 'Lighting Designer',
        4 => 'Paisajista',
        5 => 'Comercializador',
    ];

    protected $hidden = ['contrasena'];

    public function getAuthPassword()
    {
        return $this->contrasena;
    }

    public function rol()
    {
        return $this->roles[$this->rol_id] ?? '-';
    }

    public function verificarPassword($password)
    {
        return Hash::check($password, $this->password);
    }

    public function downloads()
    {
        return $this->belongsToMany(Download::class, 'cliente_download')
            ->withPivot('download_count', 'last_downloaded_at')
            ->withTimestamps();
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }
public function proyectos()
{
    return $this->belongsToMany(Content::class, 'cliente_content')
        ->where('section_id', 90) 
        ->withTimestamps()
        ->orderBy('order', 'DESC');
}

    public function sampleRequests()
    {
        return $this->hasMany(SampleRequest::class);
    }

    public function getCartCountAttribute()
    {
        return $this->cartItems()->sum('quantity');
    }

    public function getCartTotalAttribute()
    {
        return $this->cartItems()->with('product')->get()->sum('price_with_discount');
    }
}