<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Cliente;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminInvoiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Invoice::with(['cliente', 'order']);

        if ($request->filled('cliente_id')) {
            $query->where('cliente_id', $request->cliente_id);
        }

        if ($request->filled('receipt_type')) {
            $query->where('receipt_type', $request->receipt_type);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('invoice_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('invoice_date', '<=', $request->date_to);
        }

        $invoices = $query->orderBy('created_at', 'desc')->paginate(20);
        $clientes = Cliente::where('status', 1)->orderBy('nombre')->get();

        return view('admin.invoices.index', compact('invoices', 'clientes'));
    }

    public function create()
    {
        $clientes = Cliente::where('status', 1)->orderBy('nombre')->get();
        $orders = Order::with('cliente')->orderBy('created_at', 'desc')->take(50)->get();
        $nextReceiptNumber = Invoice::generateReceiptNumber();
        
        return view('admin.invoices.create', compact('clientes', 'orders', 'nextReceiptNumber'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'receipt_type' => 'required|string|max:50',
            'receipt_number' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'invoice_date' => 'required|date',
            'file' => 'required|file|mimes:pdf|max:10240',
        ]);

        $filePath = $request->file('file')->storeAs('invoices', $request->file('file')->getClientOriginalName(), 'public');


        $invoiceNumber = $request->filled('invoice_number') 
            ? $request->invoice_number 
            : Invoice::generateInvoiceNumber();

        Invoice::create([
            'cliente_id' => $request->cliente_id,
            'order_id' => $request->order_id,
            'invoice_number' => $invoiceNumber,
            'receipt_number' => $request->receipt_number,
            'receipt_type' => $request->receipt_type,
            'amount' => $request->amount,
            'invoice_date' => $request->invoice_date,
            'file_path' => $filePath,
        ]);

        return redirect()->route('admin.invoices.index')
            ->with('success', 'Factura creada exitosamente');
    }

    public function destroy($id)
    {
        $invoice = Invoice::findOrFail($id);
        
        if ($invoice->file_path) {
            Storage::disk('public')->delete($invoice->file_path);
        }

        $invoice->delete();

        return redirect()->route('admin.invoices.index')
            ->with('success', 'Factura eliminada correctamente');
    }
}