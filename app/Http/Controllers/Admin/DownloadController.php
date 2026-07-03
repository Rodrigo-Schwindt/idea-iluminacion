<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Download;
use App\Models\Cliente;
use Illuminate\Http\Request;

class DownloadController extends Controller
{
    public function index()
    {
        $downloads = Download::withCount('clientes')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return view('admin.downloads.index', compact('downloads'));
    }

    public function create()
    {
        $clientes = Cliente::where('status', 1)
            ->orderBy('nombre', 'asc')
            ->get();
        
        return view('admin.downloads.create', compact('clientes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file' => 'required|file|max:51200',
            'category' => 'nullable|string|max:100',
            'expires_at' => 'nullable|date',
            'clientes' => 'nullable|array',
            'clientes.*' => 'exists:clientes,id',
        ]);
    
        $file = $request->file('file');
        
        $originalName = $file->getClientOriginalName();
        $mimeType = $file->getMimeType();
        $fileSize = $file->getSize();
        
        $fileName = time() . '_' . $originalName;
        $file->move(public_path('downloads'), $fileName);
        $filePath = 'downloads/' . $fileName;
    
        $download = Download::create([
            'title' => $request->title,
            'description' => $request->description,
            'file_path' => $filePath,
            'file_name' => $originalName,
            'file_type' => $mimeType,
            'file_size' => $fileSize,
            'category' => $request->category,
            'expires_at' => $request->expires_at,
            'is_active' => $request->has('is_active'),
        ]);
    
        if ($request->has('clientes')) {
            $download->clientes()->attach($request->clientes);
        }
    
        return redirect()
            ->route('admin.downloads.index')
            ->with('success', 'Archivo subido correctamente');
    }

    public function edit(Download $download)
    {
        $clientes = Cliente::where('status', 1)
            ->orderBy('nombre', 'asc')
            ->get();
        
        $assignedClientes = $download->clientes->pluck('id')->toArray();
        
        return view('admin.downloads.edit', compact('download', 'clientes', 'assignedClientes'));
    }

    public function update(Request $request, Download $download)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file' => 'nullable|file|max:51200',
            'category' => 'nullable|string|max:100',
            'expires_at' => 'nullable|date',
            'clientes' => 'nullable|array',
            'clientes.*' => 'exists:clientes,id',
        ]);
    
        if ($request->hasFile('file')) {
            $oldFilePath = public_path($download->file_path);
            if (file_exists($oldFilePath)) {
                unlink($oldFilePath);
            }
            
            $file = $request->file('file');
            
            $originalName = $file->getClientOriginalName();
            $mimeType = $file->getMimeType();
            $fileSize = $file->getSize();
            
            $fileName = time() . '_' . $originalName;
            $file->move(public_path('downloads'), $fileName);
            $filePath = 'downloads/' . $fileName;
            
            $download->update([
                'file_path' => $filePath,
                'file_name' => $originalName,
                'file_type' => $mimeType,
                'file_size' => $fileSize,
            ]);
        }
    
        $download->update([
            'title' => $request->title,
            'description' => $request->description,
            'category' => $request->category,
            'expires_at' => $request->expires_at,
            'is_active' => $request->has('is_active'),
        ]);
    
        if ($request->has('clientes')) {
            $download->clientes()->sync($request->clientes);
        } else {
            $download->clientes()->detach();
        }
    
        return redirect()
            ->route('admin.downloads.index')
            ->with('success', 'Archivo actualizado correctamente');
    }

    public function destroy(Download $download)
    {
        $filePath = public_path($download->file_path);
        if (file_exists($filePath)) {
            unlink($filePath);
        }
        
        $download->delete();
        
        return redirect()
            ->route('admin.downloads.index')
            ->with('success', 'Archivo eliminado correctamente');
    }

    public function showClientes(Download $download)
    {
        $clientes = $download->clientes()
            ->withPivot('download_count', 'last_downloaded_at')
            ->orderBy('nombre', 'asc')
            ->get();
        
        return view('admin.downloads.clientes', compact('download', 'clientes'));
    }
}