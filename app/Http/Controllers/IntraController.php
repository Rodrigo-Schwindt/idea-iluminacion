<?php

namespace App\Http\Controllers;

use App\Models\Content;
use App\Models\Folder;
use App\Models\Product;
use App\Models\Inspiration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IntraController extends Controller
{
    public function intra()
    {
        $section1 = Content::where('section_id', 35)->first() ?? new Content();
        return view('admin.intra.index', compact('section1'));       
    }

    public function miPerfil()
    {
        $section1 = Content::where('section_id', 36)->first() ?? new Content();
        $section2 = Content::where('section_id', 37)->first() ?? new Content();
        $section3 = Content::where('section_id', 38)->first() ?? new Content();
        $section4 = Content::where('section_id', 39)->first() ?? new Content();
        return view('admin.intra.mi-perfil', compact('section1','section2','section3','section4'));       
    }

    public function misProyectos()
    {
        $section1 = Content::where('section_id', 40)->first() ?? new Content();
        $folders = Folder::where('cliente_id', Auth::guard('cliente')->id())
            ->orderBy('order', 'ASC')
            ->get();
        
        return view('admin.cuenta-profesional', compact('section1', 'folders'));       
    }

    public function createFolder(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $folder = Folder::create([
            'cliente_id' => Auth::guard('cliente')->id(),
            'name' => $request->name,
            'description' => $request->description,
            'order' => Folder::where('cliente_id', Auth::guard('cliente')->id())->max('order') + 1,
        ]);

        return response()->json([
            'success' => true,
            'folder' => $folder,
            'message' => 'Carpeta creada exitosamente',
        ]);
    }

    public function updateFolder(Request $request, $id)
    {
        $folder = Folder::where('cliente_id', Auth::guard('cliente')->id())
            ->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $folder->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return response()->json([
            'success' => true,
            'folder' => $folder,
            'message' => 'Carpeta actualizada exitosamente',
        ]);
    }

    public function deleteFolder($id)
    {
        $folder = Folder::where('cliente_id', Auth::guard('cliente')->id())
            ->findOrFail($id);
        
        $folder->delete();

        return response()->json([
            'success' => true,
            'message' => 'Carpeta eliminada exitosamente',
        ]);
    }

    public function showFolder($id)
    {
        $folder = Folder::where('cliente_id', Auth::guard('cliente')->id())
            ->with(['products.images', 'contents', 'inspirations'])
            ->findOrFail($id);

        return view('admin.intra.folder-detail', compact('folder'));
    }

    public function addItemToFolder(Request $request, $id)
    {
        $folder = Folder::where('cliente_id', Auth::guard('cliente')->id())
            ->findOrFail($id);

        $request->validate([
            'item_type' => 'required|in:product,content,inspiration',
            'item_id' => 'required|integer',
        ]);

        $itemableType = match($request->item_type) {
            'product' => Product::class,
            'content' => Content::class,
            'inspiration' => Inspiration::class,
        };

        // Verificar si ya existe
        $exists = $folder->items()
            ->where('itemable_type', $itemableType)
            ->where('itemable_id', $request->item_id)
            ->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'El item ya está en esta carpeta',
            ], 422);
        }

        $folder->items()->create([
            'itemable_type' => $itemableType,
            'itemable_id' => $request->item_id,
            'order' => $folder->items()->max('order') + 1,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Item agregado exitosamente',
        ]);
    }

    public function removeItemFromFolder($folderId, $itemId)
    {
        $folder = Folder::where('cliente_id', Auth::guard('cliente')->id())
            ->findOrFail($folderId);

        $folder->items()->where('id', $itemId)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Item eliminado de la carpeta',
        ]);
    }
}

/*     public function misDescargas()
    {
        $section1   = Content::where('section_id', 41)->first() ?? new Content();
        return view('admin.cuenta-profesional', compact('section1'));       
    }

    public function misFavoritos()
    {
        $section1   = Content::where('section_id', 42)->first() ?? new Content();
        return view('admin.cuenta-profesional', compact('section1'));       
    }

    public function muestras()
    {
        $section1   = Content::where('section_id', 43)->first() ?? new Content();
        return view('admin.cuenta-profesional', compact('section1'));       
    } */

