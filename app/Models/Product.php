<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Product extends Model
{
    protected $fillable = [
        'pimcore_id',
        'code',
        'key',
        'name',
        'price',
        'category',
        'brand',
        'codigo_agrupa', 
        'pimcore_image_url',
        'pimcore_image_filename',
        'pimcore_data',
        'custom_title',
        'custom_description',
        'custom_image',
        'color_image',
        'is_active',
        'inspirational_image_url',
        'catalog_url',
        'cad_url',
        'photometric_url',
        'sample_available',
        'disponible',
        'last_sync_at',
        'product_category_id',
        'family_name',
        'product_folder',
        'dim_value',
        'driver_format',
        'template',
        'sort_order',
    ];

    protected $casts = [
        'pimcore_data' => 'array',
        'price' => 'decimal:2',
        'is_active' => 'boolean',
        'sample_available' => 'boolean',
        'disponible' => 'boolean',
        'last_sync_at' => 'datetime',
        'template' => 'integer',
    ];

    public function productCategory()
    {
        return $this->belongsTo(ProductCategory::class);
    }

    public function contents()
    {
        return $this->belongsToMany(Content::class);
    }

    public function spaces()
    {
        return $this->belongsToMany(Space::class, 'product_space');
    }
    
    public function inspirations()
    {
        return $this->hasManyThrough(
            Inspiration::class,
            Space::class,
            'id',
            'id', 
            'id', 
            'inspiration_id' 
        )->distinct();
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('order');
    }

    public function galleryImages()
    {
        return $this->hasMany(ProductImage::class)->where('type', 'gallery')->orderBy('order');
    }

    public function mainImage()
    {
        return $this->hasOne(ProductImage::class)->where('type', 'main');
    }

    public function sampleRequests()
    {
        return $this->hasMany(SampleRequest::class);
    }

    public function variantes()
    {
        return $this->hasMany(Product::class, 'product_folder', 'product_folder')
            ->whereNotNull('codigo_agrupa')
            ->where('id', '!=', $this->id);
    }


    public function isPadre(): bool
    {
        return is_null($this->codigo_agrupa);
    }

    public function esVariante(): bool
    {
        return !is_null($this->codigo_agrupa);
    }


    public function getNombrePadre(): ?string
    {
        if (!isset($this->pimcore_data['fullpath'])) {
            return null;
        }

        $parts = explode('/', $this->pimcore_data['fullpath']);
        return $parts[count($parts) - 2] ?? null;
    }

    public function getFamilyName(): ?string
    {
        if ($this->family_name) {
            return $this->family_name;
        }
        $fullPath = data_get($this->pimcore_data, 'fullpath', '');
        $parts = explode('/', trim($fullPath, '/'));
        return $parts[2] ?? null;
    }

    public function getPrimerHijo()
    {
        $folder = $this->product_folder;
        if (!$folder) return null;

        return static::where('is_active', true)
            ->whereNotNull('codigo_agrupa')
            ->where('product_folder', $folder)
            ->orderBy('name', 'ASC')
            ->first();
    }

    public function getImagenPropia()
    {
        if ($this->color_image) {
            return asset($this->color_image);
        }

        if ($this->custom_image) {
            return asset($this->custom_image);
        }

        return null;
    }

    public function getPrimerHijoConImagen()
    {
        $folder = $this->product_folder;
        if (!$folder) return null;

        $children = static::where('is_active', true)
            ->whereNotNull('codigo_agrupa')
            ->where('product_folder', $folder)
            ->orderBy('name', 'ASC')
            ->get();

        return $children->first(fn ($child) => $child->hasImage()) ?? $children->first();
    }

    public function getPrimerHijoConImagenPropia()
    {
        $folder = $this->product_folder;
        if (!$folder) return null;

        $children = static::where('is_active', true)
            ->whereNotNull('codigo_agrupa')
            ->where('product_folder', $folder)
            ->orderBy('name', 'ASC')
            ->get();

        return $children->first(fn ($child) => !empty($child->getImagenPropia()));
    }

 

    protected function displayTitle(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->custom_title ?? $this->name
        );
    }

    protected function displayDescription(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->custom_description ?? $this->pimcore_data['texLDP'] ?? null
        );
    }

    protected function displayImage(): Attribute
    {
        return Attribute::make(
            get: function () {
                if ($this->color_image) {
                    return asset($this->color_image);
                }

                if ($this->custom_image) {
                    return asset($this->custom_image);
                }

                if ($this->pimcore_image_url) {
                    return $this->pimcore_image_url;
                }

                $firstGalleryImage = $this->images()->first();
                return $firstGalleryImage?->image_url;
            }
        );
    }

    public function hasImage(): bool
    {
        return $this->color_image !== null
            || $this->custom_image !== null
            || $this->pimcore_image_url !== null
            || $this->images()->exists();
    }

    protected static function booted(): void
    {
        static::addGlobalScope('activeCategory', function ($query) {
            $query->where(function ($q) {
                $q->whereNull('product_category_id')
                  ->orWhereHas('productCategory', fn($cat) => $cat->where('is_active', true));
            });
        });
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }


    public function scopePadres($query)
    {
        return $query->whereNull('codigo_agrupa');
    }

  
    public function scopeVariantes($query)
    {
        return $query->whereNotNull('codigo_agrupa');
    }


    public function scopeSearch($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('code', 'like', "%{$search}%")
              ->orWhere('custom_title', 'like', "%{$search}%");
        });
    }
}
