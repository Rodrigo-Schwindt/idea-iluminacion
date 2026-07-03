<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Space extends Model
{
    protected $fillable = [
        'inspiration_id',
        'name',
        'description',
        'order',
    ];

    public function inspiration()
    {
        return $this->belongsTo(Inspiration::class);
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_space');
    }
}