<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\SampleRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SampleRequestController extends Controller
{
    public function store(Request $request)
    {
        if (!Auth::guard('cliente')->check()) {
            return response()->json(['error' => 'Debes iniciar sesión'], 401);
        }

        $request->validate([
            'product_id' => 'required|exists:products,id',
            'notes' => 'nullable|string|max:500',
        ]);

        $product = Product::findOrFail($request->product_id);

        if (!$product->sample_available) {
            return response()->json(['error' => 'Este producto no tiene muestras disponibles'], 400);
        }

        $existingRequest = SampleRequest::where('cliente_id', Auth::guard('cliente')->id())
            ->where('product_id', $request->product_id)
            ->whereIn('status', ['pendiente', 'aprobada'])
            ->first();

        if ($existingRequest) {
            return response()->json(['error' => 'Ya tienes una solicitud pendiente para este producto'], 400);
        }

        $sampleRequest = SampleRequest::create([
            'cliente_id' => Auth::guard('cliente')->id(),
            'product_id' => $request->product_id,
            'notes' => $request->notes,
            'status' => 'pendiente',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Solicitud de muestra enviada correctamente'
        ]);
    }

    public function index()
    {
        $cliente = Auth::guard('cliente')->user();
        $sampleRequests = SampleRequest::with('product.images')
            ->where('cliente_id', $cliente->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('sample_requests.index', compact('sampleRequests'));
    }
}