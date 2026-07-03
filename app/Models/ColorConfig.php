<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ColorConfig extends Model
{
    protected $fillable = ['name', 'hex', 'sort_order'];

    public static function getMap(): array
    {
        return static::orderBy('sort_order')->pluck('hex', 'name')->toArray();
    }

    public static function getHex(string $colorName): string
    {
        return static::where('name', $colorName)->value('hex') ?? '#CCCCCC';
    }

    public static function getOrderedNames(): array
    {
        return static::orderBy('sort_order')->pluck('name')->toArray();
    }
}
