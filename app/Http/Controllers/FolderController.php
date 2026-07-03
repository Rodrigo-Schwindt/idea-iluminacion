<?php

namespace App\Http\Controllers;

use App\Models\Folder;
use App\Models\FolderItem;
use App\Models\Product;
use App\Models\Content;
use App\Models\Inspiration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class FolderController extends Controller
{
    public function __construct()
    {
        $this->middleware('checkcliente');
    }

    public function index()
    {
        $folders = Folder::where('cliente_id', Auth::guard('cliente')->id())
            ->orderBy('order', 'ASC')
            ->get();
        
        return view('client.folders.index', compact('folders'));
    }

    public function getUserFolders()
    {
        $folders = Folder::where('cliente_id', Auth::guard('cliente')->id())
            ->withCount(['products', 'contents', 'inspirations'])
            ->orderBy('order', 'ASC')
            ->get()
            ->map(function($folder) {
                $folder->thumbnail = $folder->getThumbnailUrl();
                return $folder;
            });
        
        return response()->json($folders);
    }

    public function store(Request $request)
    {
        try {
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
        } catch (\Exception $e) {
            Log::error('Error creating folder: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al crear la carpeta: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function update(Request $request, $id)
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

    public function destroy($id)
    {
        $folder = Folder::where('cliente_id', Auth::guard('cliente')->id())
            ->findOrFail($id);
        
        $folder->delete();

        return response()->json([
            'success' => true,
            'message' => 'Carpeta eliminada exitosamente',
        ]);
    }

    public function show($id)
    {
        $folder = Folder::where('cliente_id', Auth::guard('cliente')->id())
            ->with(['products.images', 'contents', 'inspirations.spaces.products'])
            ->findOrFail($id);

        if (request()->wantsJson() || request()->ajax()) {
            $folder->inspirations->transform(function($inspiration) {
                $primerPadre = $inspiration->spaces
                    ->flatMap(fn($space) => $space->products)
                    ->first(fn($p) => is_null($p->codigo_agrupa));
                $inspiration->producto_padre_nombre = $primerPadre?->display_title;
                $inspiration->producto_padre_id = $primerPadre?->id;
                return $inspiration;
            });

            return response()->json([
                'success' => true,
                'folder' => $folder
            ]);
        }
    
        return view('client.folders.show', compact('folder'));
    }

    public function addItem(Request $request, $id)
    {
        try {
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

            $exists = FolderItem::where('folder_id', $folder->id)
                ->where('itemable_type', $itemableType)
                ->where('itemable_id', $request->item_id)
                ->exists();

            if ($exists) {
                return response()->json([
                    'success' => false,
                    'message' => 'El item ya está en esta carpeta',
                ], 422);
            }

            $item = FolderItem::create([
                'folder_id' => $folder->id,
                'itemable_type' => $itemableType,
                'itemable_id' => $request->item_id,
                'order' => FolderItem::where('folder_id', $folder->id)->max('order') + 1,
            ]);

            Log::info('Item added to folder', [
                'folder_id' => $folder->id,
                'item_type' => $itemableType,
                'item_id' => $request->item_id,
            ]);

            return response()->json([
                'success' => true,
                'item' => $item,
                'message' => 'Item agregado exitosamente',
            ]);

        } catch (\Exception $e) {
            Log::error('Error adding item to folder: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar el item: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function removeItem($folderId, $itemId)
    {
        $folder = Folder::where('cliente_id', Auth::guard('cliente')->id())
            ->findOrFail($folderId);

        $folder->items()->where('id', $itemId)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Item eliminado de la carpeta',
        ]);
    }

    public function checkFavorited($type, $id)
    {
        $itemableType = match($type) {
            'product' => Product::class,
            'content' => Content::class,
            'inspiration' => Inspiration::class,
            default => null,
        };

        if (!$itemableType) {
            return response()->json(['favorited' => false]);
        }

        $exists = FolderItem::where('itemable_type', $itemableType)
            ->where('itemable_id', $id)
            ->whereHas('folder', function($q) {
                $q->where('cliente_id', Auth::guard('cliente')->id());
            })
            ->exists();

        return response()->json(['favorited' => $exists]);
    }
}