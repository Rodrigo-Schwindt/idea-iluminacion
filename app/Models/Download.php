<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Download extends Model
{
    protected $fillable = [
        'title',
        'description',
        'file_path',
        'external_url',
        'file_name',
        'file_type',
        'file_size',
        'category',
        'is_active',
        'expires_at'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'expires_at' => 'date',
    ];

    public function clientes()
    {
        return $this->belongsToMany(Cliente::class, 'cliente_download')
            ->withPivot('download_count', 'last_downloaded_at')
            ->withTimestamps();
    }

    public function isExpired()
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    public function getFileSizeFormattedAttribute()
    {
        $bytes = $this->file_size;
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        }
        return $bytes . ' bytes';
    }

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($download) {
            $filePath = public_path($download->file_path);
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        });
    }
}