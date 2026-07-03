<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SampleRequest extends Model
{
    protected $fillable = [
        'cliente_id',
        'product_id',
        'status',
        'notes',
        'admin_notes',
        'approved_at',
        'delivered_at',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'pendiente' => '<span class="badge bg-warning">Pendiente</span>',
            'aprobada' => '<span class="badge bg-info">Aprobada</span>',
            'entregada' => '<span class="badge bg-success">Entregada</span>',
            'rechazada' => '<span class="badge bg-danger">Rechazada</span>',
            default => '<span class="badge bg-secondary">Desconocido</span>',
        };
    }

    public function scopePendientes($query)
    {
        return $query->where('status', 'pendiente');
    }

    public function scopeAprobadas($query)
    {
        return $query->where('status', 'aprobada');
    }
}