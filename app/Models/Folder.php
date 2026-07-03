<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Folder extends Model
{
    protected $fillable = [
        'cliente_id',
        'name',
        'description',
        'order',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function items()
    {
        return $this->hasMany(FolderItem::class)->orderBy('order');
    }

    public function products()
    {
        return $this->morphedByMany(Product::class, 'itemable', 'folder_items')
            ->withPivot('order')
            ->orderBy('folder_items.order');
    }
    public function getFolderImages()
{
    $images = [];
    
    $products = $this->products()->with('images')->limit(3)->get();
    foreach ($products as $product) {
        if ($product->pimcore_image_url) {
            $images[] = $product->pimcore_image_url;
        } elseif ($product->display_image) {
            $images[] = $product->display_image;
        }
        if (count($images) >= 3) break;
    }
    
    if (count($images) < 3) {
        $contents = $this->contents()->limit(3 - count($images))->get();
        foreach ($contents as $content) {
            if ($content->img1) {
                $url = $content->img1;
                if (!filter_var($url, FILTER_VALIDATE_URL)) {
                    $url = asset($url);
                }
                $images[] = $url;
            }
            if (count($images) >= 3) break;
        }
    }
    
    if (count($images) < 3) {
        $inspirations = $this->inspirations()->limit(3 - count($images))->get();
        foreach ($inspirations as $inspiration) {
            if ($inspiration->image) {
                $url = $inspiration->image;
                if (!filter_var($url, FILTER_VALIDATE_URL)) {
                    $url = asset($url);
                }
                $images[] = $url;
            }
            if (count($images) >= 3) break;
        }
    }
    
    return $images;
}

    public function contents()
    {
        return $this->morphedByMany(Content::class, 'itemable', 'folder_items')
            ->withPivot('order')
            ->orderBy('folder_items.order');
    }

    public function inspirations()
    {
        return $this->morphedByMany(Inspiration::class, 'itemable', 'folder_items')
            ->withPivot('order')
            ->orderBy('folder_items.order');
    }

    public function getThumbnailUrl()
    {
        $firstItem = $this->items()->with('itemable')->first();
        
        if (!$firstItem || !$firstItem->itemable) {
            return asset('img/folder-placeholder.png');
        }

        $item = $firstItem->itemable;

        if ($item instanceof Product) {
            if ($item->pimcore_image_url) {
                return $item->pimcore_image_url;
            }
            if ($item->display_image) {
                return $item->display_image;
            }
            $firstImage = $item->images()->first();
            if ($firstImage) {
                return $firstImage->image_url;
            }
        }

        if ($item instanceof Content) {
            if ($item->content3) {
                if (filter_var($item->content3, FILTER_VALIDATE_URL)) {
                    return $item->content3;
                }
                return asset($item->content3);
            }
        }

        if ($item instanceof Inspiration) {
            if ($item->image) {
                if (filter_var($item->image, FILTER_VALIDATE_URL)) {
                    return $item->image;
                }
                return asset($item->image);
            }
        }

        return asset('img/folder-placeholder.png');
    }
}