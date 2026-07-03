<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'order_number',
        'cliente_id',
        'subtotal',
        'discount_amount',
        'iva',
        'total',
        'delivery_type',
        'message',
        'payment_method',
        'attachment',
        'delivery_address',
        'delivery_postal_code',
        'status',
        'purchase_date',
        'delivery_date',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'iva' => 'decimal:2',
        'total' => 'decimal:2',
        'purchase_date' => 'date',
        'delivery_date' => 'date',
    ];

    /**
     * Generar número de orden único
     */
    public static function generateOrderNumber()
    {
        $lastOrder = self::orderBy('id', 'desc')->first();
        $nextNumber = $lastOrder ? (int)$lastOrder->order_number + 1 : 1;
        return str_pad($nextNumber, 8, '0', STR_PAD_LEFT);
    }

    /**
     * Relación con Cliente
     */
    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    /**
     * Relación con items de la orden
     */
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Obtener el nombre del estado
     */
    public function getStatusNameAttribute()
    {
        $statuses = [
            'pendiente' => 'Pendiente',
            'proceso' => 'En Proceso',
            'enviado' => 'Enviado',
            'entregado' => 'Entregado',
            'cancelado' => 'Cancelado',
        ];

        return $statuses[$this->status] ?? 'Desconocido';
    }

    /**
     * Obtener el badge color del estado
     */
    public function getStatusBadgeAttribute()
    {
        $badges = [
            'pendiente' => 'warning',
            'proceso' => 'info',
            'enviado' => 'primary',
            'entregado' => 'success',
            'cancelado' => 'danger',
        ];

        return $badges[$this->status] ?? 'secondary';
    }

    /**
     * Obtener nombre del tipo de entrega
     */
    public function getDeliveryTypeNameAttribute()
    {
        $types = [
            'retiro' => 'Retiro Cliente',
            'reparto' => 'Reparto Idea Iluminación',
            'convenir' => 'A Convenir (interior del país)',
        ];

        return $types[$this->delivery_type] ?? '-';
    }

    /**
     * Obtener nombre del método de pago
     */
    public function getPaymentMethodNameAttribute()
    {
        $methods = [
            'mercadopago' => 'Mercado Pago',
            'transferencia' => 'Transferencia',
            'efectivo' => 'Efectivo',
        ];

        return $methods[$this->payment_method] ?? '-';
    }

    /**
     * Scope para filtrar por cliente
     */
    public function scopeForCliente($query, $clienteId)
    {
        return $query->where('cliente_id', $clienteId);
    }

    /**
     * Scope para filtrar por estado
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope para ordenar por más recientes
     */
    public function scopeRecent($query)
    {
        return $query->orderBy('created_at', 'desc');
    }
}