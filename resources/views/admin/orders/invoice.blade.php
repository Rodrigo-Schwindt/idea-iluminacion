<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Factura #{{ $order->order_number }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.6;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #BC6935;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #BC6935;
            margin: 0;
        }
        .info-section {
            margin-bottom: 20px;
        }
        .info-section h3 {
            background-color: #f7f7f7;
            padding: 10px;
            margin: 0 0 10px 0;
            border-left: 4px solid #BC6935;
        }
        .info-row {
            display: table;
            width: 100%;
            margin-bottom: 5px;
        }
        .info-label {
            display: table-cell;
            width: 150px;
            font-weight: bold;
        }
        .info-value {
            display: table-cell;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        table thead {
            background-color: #f7f7f7;
        }
        table th {
            padding: 10px;
            text-align: left;
            border-bottom: 2px solid #BC6935;
        }
        table td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .totals {
            margin-top: 20px;
            float: right;
            width: 300px;
        }
        .totals-row {
            display: table;
            width: 100%;
            margin-bottom: 5px;
        }
        .totals-label {
            display: table-cell;
            text-align: right;
            padding-right: 20px;
        }
        .totals-value {
            display: table-cell;
            text-align: right;
            font-weight: bold;
        }
        .grand-total {
            border-top: 2px solid #BC6935;
            padding-top: 10px;
            margin-top: 10px;
            font-size: 16px;
        }
        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }
        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: bold;
        }
        .badge-warning { background-color: #ffc107; color: #000; }
        .badge-info { background-color: #17a2b8; color: #fff; }
        .badge-primary { background-color: #007bff; color: #fff; }
        .badge-success { background-color: #28a745; color: #fff; }
        .badge-danger { background-color: #dc3545; color: #fff; }
    </style>
</head>
<body>
    <div class="header">
        <h1>FACTURA</h1>
        <p style="margin: 5px 0;">Nº {{ $order->order_number }}</p>
        <p style="margin: 5px 0;">Fecha: {{ $order->purchase_date->format('d/m/Y') }}</p>
    </div>

    <div class="info-section">
        <h3>Información del Cliente</h3>
        <div class="info-row">
            <div class="info-label">Nombre:</div>
            <div class="info-value">{{ $order->cliente->nombre }} {{ $order->cliente->apellido }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Email:</div>
            <div class="info-value">{{ $order->cliente->email }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Teléfono:</div>
            <div class="info-value">{{ $order->cliente->telefono ?? 'No especificado' }}</div>
        </div>
        @if($order->cliente->empresa)
        <div class="info-row">
            <div class="info-label">Empresa:</div>
            <div class="info-value">{{ $order->cliente->empresa }}</div>
        </div>
        @endif
    </div>

    <div class="info-section">
        <h3>Información de Entrega</h3>
        <div class="info-row">
            <div class="info-label">Tipo:</div>
            <div class="info-value">{{ $order->delivery_type_name }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Dirección:</div>
            <div class="info-value">{{ $order->delivery_address ?? 'No especificada' }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Código Postal:</div>
            <div class="info-value">{{ $order->delivery_postal_code ?? 'No especificado' }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Fecha Entrega:</div>
            <div class="info-value">{{ $order->delivery_date ? $order->delivery_date->format('d/m/Y') : 'Pendiente' }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Estado:</div>
            <div class="info-value">
                @php
                    $badgeClass = 'badge-' . $order->status_badge;
                @endphp
                <span class="badge {{ $badgeClass }}">{{ $order->status_name }}</span>
            </div>
        </div>
    </div>

    <div class="info-section">
        <h3>Detalle del Pedido</h3>
        <table>
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Producto</th>
                    <th class="text-center">Cant.</th>
                    <th class="text-right">Precio Unit.</th>
                    <th class="text-right">Descuento</th>
                    <th class="text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->product_code }}</td>
                    <td>{{ $item->product_name }}</td>
                    <td class="text-center">{{ $item->quantity }}</td>
                    <td class="text-right">${{ number_format($item->unit_price, 2, ',', '.') }}</td>
                    <td class="text-right">
                        @if($item->discount_percentage > 0)
                            {{ $item->discount_percentage }}%
                        @else
                            -
                        @endif
                    </td>
                    <td class="text-right">${{ number_format($item->total, 2, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="totals">
        <div class="totals-row">
            <div class="totals-label">Subtotal:</div>
            <div class="totals-value">${{ number_format($order->subtotal, 2, ',', '.') }}</div>
        </div>
        @if($order->discount_amount > 0)
        <div class="totals-row">
            <div class="totals-label">Descuento:</div>
            <div class="totals-value">-${{ number_format($order->discount_amount, 2, ',', '.') }}</div>
        </div>
        @endif
        <div class="totals-row">
            <div class="totals-label">IVA (21%):</div>
            <div class="totals-value">${{ number_format($order->iva, 2, ',', '.') }}</div>
        </div>
        <div class="totals-row grand-total">
            <div class="totals-label">TOTAL:</div>
            <div class="totals-value">${{ number_format($order->total, 2, ',', '.') }}</div>
        </div>
    </div>

    <div style="clear: both;"></div>

    <div class="footer">
        <p><strong>Idea Iluminación</strong></p>
        <p>Documento generado el {{ now()->format('d/m/Y H:i') }}</p>
        <p>Venta sujeta a disponibilidad en stock - Los precios se encuentran expresados en pesos - El plazo de entrega se coordina con la empresa</p>
    </div>
</body>
</html>