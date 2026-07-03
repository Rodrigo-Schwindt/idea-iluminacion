<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    protected $fillable = [
        'cliente_id',
        'product_id',
        'quantity',
        'price',
        'discount_percentage',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'price' => 'decimal:2',
        'discount_percentage' => 'decimal:2',
    ];

    /**
     * Relación con Cliente
     */
    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    /**
     * Relación con Product
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Calcular subtotal (precio * cantidad)
     */
    public function getSubtotalAttribute()
    {
        return $this->price * $this->quantity;
    }

    /**
     * Calcular descuento en pesos
     */
    public function getDiscountAmountAttribute()
    {
        return ($this->subtotal * $this->discount_percentage) / 100;
    }

    /**
     * Calcular precio con descuento
     */
    public function getPriceWithDiscountAttribute()
    {
        return $this->subtotal - $this->discount_amount;
    }

    /**
     * Scope para obtener items de un cliente específico
     */
    public function scopeForCliente($query, $clienteId)
    {
        return $query->where('cliente_id', $clienteId);
    }
}