<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\SampleRequest;
use Illuminate\Http\Request;

class SampleRequestController extends Controller
{
    public function index()
    {
        $sampleRequests = SampleRequest::with(['cliente', 'product'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.sample_requests.index', compact('sampleRequests'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pendiente,aprobada,entregada,rechazada',
            'admin_notes' => 'nullable|string|max:500',
        ]);

        $sampleRequest = SampleRequest::findOrFail($id);
        $sampleRequest->status = $request->status;
        $sampleRequest->admin_notes = $request->admin_notes;

        if ($request->status === 'aprobada' && !$sampleRequest->approved_at) {
            $sampleRequest->approved_at = now();
        }

        if ($request->status === 'entregada' && !$sampleRequest->delivered_at) {
            $sampleRequest->delivered_at = now();
        }

        $sampleRequest->save();

        return back()->with('success', 'Estado actualizado correctamente');
    }

    public function toggleProductAvailability($id)
    {
        $product = Product::findOrFail($id);
        $product->sample_available = !$product->sample_available;
        $product->save();

        return back()->with('success', 'Disponibilidad de muestra actualizada');
    }
}