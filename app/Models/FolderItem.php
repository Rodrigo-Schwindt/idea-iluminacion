<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FolderItem extends Model
{
    protected $fillable = [
        'folder_id',
        'itemable_id',
        'itemable_type',
        'order',
    ];

    public function folder()
    {
        return $this->belongsTo(Folder::class);
    }

    public function itemable()
    {
        return $this->morphTo();
    }
}