<?php

namespace App\Http\Controllers;

use App\Models\Inspiration;
use App\Models\Space;
use App\Models\Product;
use Illuminate\Http\Request;

class InspirationPageController extends Controller
{
    public function index(Request $request)
    {
        $espacios = Space::select('name')
            ->groupBy('name')
            ->orderBy('name', 'ASC')
            ->get();
        
        $productos = Product::active()
            ->padres()
            ->whereHas('spaces.inspiration', function($q) {
                $q->where('is_active', true);
            })
            ->orderBy('name', 'ASC')
            ->get();

        $query = Inspiration::where('is_active', true)
            ->with(['spaces.products']);

        if ($request->filled('espacio')) {
            $query->whereHas('spaces', function($q) use ($request) {
                $q->where('spaces.name', $request->espacio);
            });
        }

        if ($request->filled('producto')) {
            $query->whereHas('spaces.products', function($q) use ($request) {
                $q->where('products.id', $request->producto);
            });
        }

        if ($request->filled('ordenar')) {
            if ($request->ordenar == 'asc') {
                $query->orderBy('order', 'ASC');
            } else {
                $query->orderBy('order', 'DESC');
            }
        } else {
            $query->orderBy('order', 'ASC');
        }

        $inspiraciones = $query->paginate(22)->appends($request->all());

        $inspiraciones->getCollection()->transform(function($inspiracion) {
            $inspiracion->espacios_nombres = $inspiracion->spaces->pluck('name')->unique()->implode(', ');
            $primerPadre = $inspiracion->spaces
                ->flatMap(fn($space) => $space->products)
                ->first(fn($p) => is_null($p->codigo_agrupa));
            $inspiracion->producto_padre_nombre = $primerPadre?->display_title;
            $inspiracion->producto_padre_id = $primerPadre?->id;
            return $inspiracion;
        });

        return view('inspiracion', compact('inspiraciones', 'espacios', 'productos'));
    }
}
