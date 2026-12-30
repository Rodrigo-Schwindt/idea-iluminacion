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
        'pimcore_missing_at',
        'pimcore_missing_count',
        'product_category_id',
        'family_name',
        'product_folder',
        'abuelo_folder',
        'is_abuelo',
        'oculto_por_jerarquia',
        'dim_value',
        'driver_format',
        'template',
        'sort_order',
    ];

    protected $casts = [
        'pimcore_data' => 'array',
        'price' => 'decimal:2',
        'is_active' => 'boolean',
        'is_abuelo' => 'boolean',
        'oculto_por_jerarquia' => 'boolean',
        'sample_available' => 'boolean',
        'disponible' => 'boolean',
        'last_sync_at' => 'datetime',
        'pimcore_missing_at' => 'datetime',
        'pimcore_missing_count' => 'integer',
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

    public function getDescargasPimcore(): array
    {
        $data = $this->pimcore_data ?? [];

        $url = function ($asset) {
            $items = is_array($asset) && array_is_list($asset) ? $asset : [$asset];

            foreach ($items as $item) {
                if (!empty($item['fullpath'])) {
                    return 'https://pim.ideailuminacion.com.ar'.$item['fullpath'];
                }
            }

            return null;
        };

        return [
            'cad' => $url($data['cadBlocks'][0]['element'] ?? null),
            'ies' => $url($data['photometricCurves'] ?? null),
            'two_d' => $url($data['twoDImage'] ?? null),
            'instrucciones' => $url($data['InstallationsInstructions'] ?? null),
            'catalogo' => $url($data['sticker'] ?? null),
        ];
    }

    public function esAbuelo(): bool
    {
        return (bool) $this->is_abuelo;
    }

    public function tieneAbuelo(): bool
    {
        return !is_null($this->abuelo_folder);
    }

    public function abuelo()
    {
        return $this->belongsTo(Product::class, 'abuelo_folder', 'product_folder');
    }

    public function padresDelAbuelo()
    {
        return $this->hasMany(Product::class, 'abuelo_folder', 'product_folder')
            ->whereNull('codigo_agrupa');
    }

    public function getPrimerPadreDelAbuelo()
    {
        if (!$this->esAbuelo() || !$this->product_folder) {
            return null;
        }

        return static::where('is_active', true)
            ->padres()
            ->where('abuelo_folder', $this->product_folder)
            ->orderBy('name', 'ASC')
            ->first();
    }

    public function getPrimerNieto()
    {
        $actual = $this;
        $visitados = [];

        while ($actual->esAbuelo() && !isset($visitados[$actual->id])) {
            $visitados[$actual->id] = true;
            $siguiente = $actual->getPrimerPadreDelAbuelo();

            if (!$siguiente) {
                return null;
            }

            $actual = $siguiente;
        }

        return $actual->getPrimerHijo() ?? $actual;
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
            get: fn () => $this->custom_title ?? $this->name ?? $this->key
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


    public function scopeAbuelos($query)
    {
        return $query->where('is_abuelo', true);
    }


    public function scopeRaices($query)
    {
        return $query->whereNull('codigo_agrupa')->whereNull('abuelo_folder');
    }


    public function scopeSearch($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('code', 'like', "%{$search}%")
              ->orWhere('key', 'like', "%{$search}%")
              ->orWhere('custom_title', 'like', "%{$search}%");
        });
    }
}
