<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminOrderController extends Controller
{
    
    public function index(Request $request)
    {
        $query = Order::with(['cliente', 'items']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('cliente_id')) {
            $query->where('cliente_id', $request->cliente_id);
        }

        if ($request->filled('order_number')) {
            $query->where('order_number', 'like', '%' . $request->order_number . '%');
        }

        if ($request->filled('date_from')) {
            $query->whereDate('purchase_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('purchase_date', '<=', $request->date_to);
        }

        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $orders = $query->paginate(20);

        $clientes = Cliente::where('status', 1)
            ->orderBy('nombre')
            ->get();

        $stats = [
            'total' => Order::count(),
            'pendiente' => Order::where('status', 'pendiente')->count(),
            'proceso' => Order::where('status', 'proceso')->count(),
            'enviado' => Order::where('status', 'enviado')->count(),
            'entregado' => Order::where('status', 'entregado')->count(),
            'cancelado' => Order::where('status', 'cancelado')->count(),
        ];

        return view('admin.orders.index', compact('orders', 'clientes', 'stats'));
    }

   
    public function show($id)
    {
        $order = Order::with(['cliente', 'items.product'])
            ->findOrFail($id);

        return view('admin.orders.show', compact('order'));
    }

   
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pendiente,proceso,enviado,entregado,cancelado'
        ]);

        $order = Order::findOrFail($id);
        $order->status = $request->status;
        $order->save();

        return response()->json([
            'success' => true,
            'message' => 'Estado actualizado correctamente',
            'status' => $order->status,
            'status_name' => $order->status_name,
            'status_badge' => $order->status_badge
        ]);
    }

  
    public function updateDeliveryDate(Request $request, $id)
    {
        $request->validate([
            'delivery_date' => 'required|date'
        ]);

        $order = Order::findOrFail($id);
        $order->delivery_date = $request->delivery_date;
        $order->save();

        return response()->json([
            'success' => true,
            'message' => 'Fecha de entrega asignada correctamente',
            'delivery_date' => $order->delivery_date->format('d/m/Y')
        ]);
    }

   
    public function downloadAttachment($id)
    {
        $order = Order::findOrFail($id);

        if (!$order->attachment) {
            return back()->with('error', 'Este pedido no tiene archivo adjunto');
        }

        $filePath = storage_path('app/public/' . $order->attachment);

        if (!file_exists($filePath)) {
            return back()->with('error', 'El archivo no existe');
        }

        return response()->download($filePath);
    }

    public function generateInvoice($id)
    {
        $order = Order::with(['cliente', 'items.product'])
            ->findOrFail($id);

        $pdf = Pdf::loadView('admin.orders.invoice', compact('order'));
        
        return $pdf->download('factura-' . $order->order_number . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        $query = Order::with(['cliente', 'items']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('cliente_id')) {
            $query->where('cliente_id', $request->cliente_id);
        }

        if ($request->filled('order_number')) {
            $query->where('order_number', 'like', '%' . $request->order_number . '%');
        }

        if ($request->filled('date_from')) {
            $query->whereDate('purchase_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('purchase_date', '<=', $request->date_to);
        }

        $orders = $query->orderBy('created_at', 'desc')->get();

        $filename = 'pedidos-' . date('Y-m-d-His') . '.csv';
        $handle = fopen('php://temp', 'w');
        
        fputcsv($handle, [
            'Nº Pedido',
            'Cliente',
            'Email',
            'Fecha Compra',
            'Fecha Entrega',
            'Estado',
            'Subtotal',
            'Descuento',
            'IVA',
            'Total',
            'Tipo Entrega',
            'Método Pago',
            'Productos'
        ]);

        foreach ($orders as $order) {
            $productos = $order->items->map(function($item) {
                return $item->product_name . ' (x' . $item->quantity . ')';
            })->implode(', ');

            fputcsv($handle, [
                $order->order_number,
                $order->cliente->nombre . ' ' . $order->cliente->apellido,
                $order->cliente->email,
                $order->purchase_date->format('d/m/Y'),
                $order->delivery_date ? $order->delivery_date->format('d/m/Y') : 'Pendiente',
                $order->status_name,
                '$' . number_format($order->subtotal, 2, ',', '.'),
                '$' . number_format($order->discount_amount, 2, ',', '.'),
                '$' . number_format($order->iva, 2, ',', '.'),
                '$' . number_format($order->total, 2, ',', '.'),
                $order->delivery_type_name,
                $order->payment_method_name,
                $productos
            ]);
        }

        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }


    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        
        if ($order->attachment) {
            Storage::disk('public')->delete($order->attachment);
        }

        $order->delete();

        return redirect()->route('admin.orders.index')
            ->with('success', 'Pedido eliminado correctamente');
    }
}