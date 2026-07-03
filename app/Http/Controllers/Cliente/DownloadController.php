<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use App\Models\Download;
use Illuminate\Support\Facades\Auth;

class DownloadController extends Controller
{
    public function download($id)
    {
        $cliente = Auth::guard('cliente')->user();
        
        $download = $cliente->downloads()
            ->where('downloads.id', $id)
            ->where('is_active', true)
            ->first();
        
        if (!$download) {
            abort(404, 'Archivo no encontrado o no tienes acceso');
        }
        
        if ($download->isExpired()) {
            abort(403, 'Este archivo ha expirado');
        }

        $cliente->downloads()->updateExistingPivot($download->id, [
            'download_count'     => \DB::raw('download_count + 1'),
            'last_downloaded_at' => now(),
        ]);

        if ($download->external_url) {
            if (str_starts_with($download->external_url, '/')) {
                return redirect($download->external_url);
            }
            return redirect()->away($download->external_url);
        }

        $filePath = public_path($download->file_path);

        if (!file_exists($filePath)) {
            abort(404, 'Archivo no encontrado en el servidor');
        }

        return response()->download($filePath, $download->file_name);
    }
}