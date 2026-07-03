<?php

namespace App\Http\Controllers;

use App\Models\Local;
use Illuminate\Http\Request;


class LocalController extends Controller
{
    /**
     * Mostrar el mapa con todos los locales
     */
    public function index()
    {
        $locales = Local::all();
        return view('donde_comprar2', compact('locales'));
    }

    /**
     * API para obtener coordenadas de una dirección
     * (Usando OpenStreetMap Nominatim - Gratuito)
     */
    public function geocode(Request $request)
    {
        $request->validate([
            'direccion' => 'required|string|min:5'
        ]);

        $direccion = urlencode($request->direccion);
        
        // Usar Nominatim (OpenStreetMap) - ¡Respetar política de uso!
        $url = "https://nominatim.openstreetmap.org/search?format=json&q={$direccion}&limit=1";
        
        // Configurar User-Agent como requerido por Nominatim
        $context = stream_context_create([
            'http' => [
                'header' => "User-Agent: MiAppLaravel/1.0 (tu@email.com)\r\n"
            ]
        ]);
        
        $response = @file_get_contents($url, false, $context);
        
        if ($response === FALSE) {
            return response()->json([
                'error' => 'No se pudo conectar con el servicio de geocodificación'
            ], 500);
        }
        
        $data = json_decode($response);
        
        if (empty($data)) {
            return response()->json([
                'error' => 'Dirección no encontrada'
            ], 404);
        }
        
        return response()->json([
            'lat' => $data[0]->lat,
            'lng' => $data[0]->lon,
            'direccion_completa' => $data[0]->display_name
        ]);
    }
}