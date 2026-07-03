<?php

namespace App\Http\Controllers;

use App\Models\Inspiration;
use App\Models\Space;
use App\Models\Product;
use Illuminate\Http\Request;

class InspirationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $inspirations = Inspiration::with('spaces')->orderBy('order', 'ASC')->paginate(10);
        return view('admin.inspiration.index', compact('inspirations'));
    }

    public function create()
    {
        return view('admin.inspiration.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|file|mimes:jpg,jpeg,png,gif,webp|max:8192',
            'order' => 'nullable|string|max:3',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('img'), $filename);
            $data['image'] = 'img/' . $filename;
        }

        $data['is_active'] = $request->has('is_active') ? 1 : 0;

        $inspiration = Inspiration::create($data);

        return redirect()->route('admin.inspiration.edit', $inspiration->id)
            ->with('success', 'Inspiración creada exitosamente');
    }

    public function edit($id)
    {
        $inspiration = Inspiration::findOrFail($id);
        $spaces = Space::where('inspiration_id', $id)->orderBy('order', 'ASC')->get();
        $products = Product::active()
            ->padres() 
            ->orderBy('name', 'ASC')
            ->get();
    
        return view('admin.inspiration.edit', compact('inspiration', 'spaces', 'products'));
    }

    public function update(Request $request, $id)
    {
        $inspiration = Inspiration::findOrFail($id);

        $data = $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|file|mimes:jpg,jpeg,png,gif,webp|max:8192',
            'order' => 'nullable|string|max:3',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {
            if ($inspiration->image && file_exists(public_path($inspiration->image))) {
                unlink(public_path($inspiration->image));
            }
            
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('img'), $filename);
            $data['image'] = 'img/' . $filename;
        }

        $data['is_active'] = $request->has('is_active') ? 1 : 0;

        $inspiration->update($data);

        return redirect()->back()->with('success', 'Inspiración actualizada');
    }

    public function destroy($id)
    {
        $inspiration = Inspiration::findOrFail($id);
        
        if ($inspiration->image && file_exists(public_path($inspiration->image))) {
            unlink(public_path($inspiration->image));
        }

        $inspiration->delete();

        return redirect()->route('admin.inspiration.index')
            ->with('success', 'Inspiración eliminada');
    }
}