<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Content;
use App\Models\ProductCategory;
use Illuminate\Http\Request;

class ProyectoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $proyectos = Content::leftJoin('sections', 'contents.section_id', 'sections.id')
            ->leftJoin('clientes', 'contents.content7', 'clientes.id')
            ->where('contents.section_id', 90)
            ->select('contents.id', 'contents.content1', 'contents.img1', 'contents.order', 'clientes.nombre as cliente','contents.title1')
            ->orderByRaw('CASE WHEN `order` IS NULL OR `order` = \'\' THEN 1 ELSE 0 END')
            ->orderByRaw('LOWER(`order`) ASC')
            ->get();

        $pProyecto = Content::where('section_id', 78)->first();
        return view('admin.proyecto.index', compact('pProyecto', 'proyectos'));
    }

    public function create()
    {
        $clientes = Cliente::orderBy('nombre', 'ASC')->get();
        $categories = ProductCategory::withCount('products')
            ->having('products_count', '>', 0)
            ->orderBy('name', 'ASC')
            ->get();
        $selectedCategories = [];
        
        return view('admin.proyecto.create', compact('clientes', 'categories', 'selectedCategories'));
    }

    public function edit($id)
    {
        $section1 = Content::where('section_id', 90)->where('proyecto_id', $id)->first() ?? new Content();
        $section2 = Content::where('section_id', 91)->where('proyecto_id', $id)->first() ?? new Content();
        $section3 = Content::where('section_id', 92)->where('proyecto_id', $id)->first() ?? new Content();
        $section4s = Content::where('section_id', 93)->where('proyecto_id', $id)->get();
        $section5s = Content::where('section_id', 94)->where('proyecto_id', $id)->orderBy('order', 'ASC')->get();
        $section6 = Content::where('section_id', 95)->where('proyecto_id', $id)->first() ?? new Content();
        $section7 = Content::where('section_id', 96)->where('proyecto_id', $id)->first() ?? new Content();

        $clientes = Cliente::orderBy('nombre', 'ASC')->get();
        $categories = ProductCategory::withCount('products')
            ->having('products_count', '>', 0)
            ->orderBy('name', 'ASC')
            ->get();
        
        $selectedCategories = [];
        if ($section1->exists) {
            $selectedCategories = $section1->productCategories()->pluck('product_categories.id')->toArray();
        }
         
        return view('admin.proyecto.edit', compact(
            'section1', 'section2', 'section3', 'section4s', 'section5s', 'section6', 'section7',
            'clientes', 'categories', 'selectedCategories'
        ));
    }
}
