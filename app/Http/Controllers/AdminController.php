<?php

namespace App\Http\Controllers;

use App\Models\Content;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'img1' => 'nullable|file|max:51200',
            'img2' => 'nullable|file|max:51200',
            'img3' => 'nullable|file|max:51200',
            'img4' => 'nullable|file|max:51200',
            'icon' => 'nullable|file|max:51200',
        ], [
            'img1.max' => 'El archivo supera el tamaño máximo permitido (50 MB).',
            'img2.max' => 'El archivo supera el tamaño máximo permitido (50 MB).',
            'img3.max' => 'El archivo supera el tamaño máximo permitido (50 MB).',
            'img4.max' => 'El archivo supera el tamaño máximo permitido (50 MB).',
            'icon.max' => 'El archivo supera el tamaño máximo permitido (50 MB).',
        ]);

        $redirect = true;
        $data = $request->all();
        
        ($request->input('content5')) 
            ? $data['content5'] = 1
            : $data['content5'] = null;

        if($request->input('content6') && $request->input('section_id') == 18) {
            $data['content6'] = 1;
        }

        if ($request->hasFile('img1')) 
            $data['img1'] = $request->file('img1')->store('img', 'public');
        if ($request->hasFile('img2')) 
            $data['img2'] = $request->file('img2')->store('img', 'public');
        if ($request->hasFile('img3')) 
            $data['img3'] = $request->file('img3')->store('img', 'public');
        if ($request->hasFile('img4')) 
            $data['img4'] = $request->file('img4')->store('img', 'public');
        
        unset($data['_token']);
        unset($data['products']);
        unset($data['categories']);

        if (!isset($data['id']) || $data['id'] === '' || $data['id'] === 'null' || $data['id'] === null || !is_numeric($data['id'])) {
            unset($data['id']);
        }
        
        if (empty($data['id']) || $data['id'] === 'null' || $data['id'] === null) {
            unset($data['id']);
        }
        
        $content = null;

        if ($request->input('id') && $request->input('id') != '') {
            $content = Content::find($request->input('id'));
        }

        if ($request->hasFile('icon')) {
            if ($content && $content->icon) {
                if (file_exists(public_path($content->icon))) {
                    unlink(public_path($content->icon));
                } elseif (\Storage::disk('public')->exists($content->icon)) {
                    \Storage::disk('public')->delete($content->icon);
                }
            }
            
            $icon = $request->file('icon');
            $iconName = time() . '_icon_' . $icon->getClientOriginalName();
            $icon->move(public_path('img'), $iconName);
            $data['icon'] = 'img/' . $iconName;
        }

        if ($request->input('section_id') == 90) {
            if ($content)
                $redirect = false;
        } else {
            $redirect = false;
        }

        if($content) {
            $content->update($data);
        } else {
            $content = Content::create($data);
        }

        if ($request->input('section_id') == 90) {
            $categorias = $request->categories ?? [];
            $content->productCategories()->sync($categorias);
        }

        if ($redirect) {
            $content->update(['proyecto_id' => $content->id]);
            return redirect()->route('admin.proyecto.edit', ['id' => $content->id]);
        }
                
        return back()->with('success', 'Guardado exitosamente');
    }

    public function delete(Content $content)
    {
        $content->delete();
        return back();
    }

    public function deleteIcon($id)
    {
        $content = Content::findOrFail($id);
        
        if ($content->icon) {
            if (file_exists(public_path($content->icon))) {
                unlink(public_path($content->icon));
            } elseif (\Storage::disk('public')->exists($content->icon)) {
                \Storage::disk('public')->delete($content->icon);
            }
            
            $content->icon = null;
            $content->save();
        }
        
        return back()->with('success', 'Icono eliminado correctamente');
    }
}