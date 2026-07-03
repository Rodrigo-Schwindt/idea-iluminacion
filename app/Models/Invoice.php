<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'cliente_id',
        'order_id',
        'invoice_number',
        'receipt_number',
        'receipt_type',
        'amount',
        'invoice_date',
        'file_path',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'invoice_date' => 'date',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public static function generateInvoiceNumber()
    {
        $lastInvoice = self::orderBy('id', 'desc')->first();
        $nextNumber = $lastInvoice ? (int)substr($lastInvoice->invoice_number, 2) + 1 : 1;
        return 'FC' . str_pad($nextNumber, 10, '0', STR_PAD_LEFT);
    }

    public static function generateReceiptNumber()
    {
        $lastOrder = \App\Models\Order::orderBy('id', 'desc')->first();
        $nextNumber = $lastOrder ? ((int)$lastOrder->order_number) + 1 : 1;
        return str_pad($nextNumber, 8, '0', STR_PAD_LEFT);
    }
}