<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inspiration extends Model
{
    protected $fillable = [
        'title',
        'description',
        'image',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function spaces()
    {
        return $this->hasMany(Space::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}