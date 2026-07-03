<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $fillable = ['opciones'];

    protected $casts = [
        'opciones' => 'array'
    ];

    public function opciones()
    {
        return json_decode('{
            "hero":     {"text": null, "image": null},
            "section1": {"text": null, "image": null},
            "section2": {"text": null, "image": null},
            "section3": [{"text": null, "image": null}, {"text": null, "image": null}, {"text": null, "image": null}],
            "section4": {"text": null, "image": null},
            "section5": {"text": null, "image": null},
            "section6": null,
            "section7": null
        }');
    }
}
