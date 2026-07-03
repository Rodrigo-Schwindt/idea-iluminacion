<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuarios   = User::all();
        return view('admin.usuarios.index', compact('usuarios'));  
    }

    public function create()
    {    
        return view('admin.usuarios.create');  
    }

    public function store(Request $request)
    {
        $data = $request->all();
        User::create($data);
        return redirect()->route('admin.usuario.index'); 
    }

    public function delete($id)
    {
        $user = User::find($id);
        $user->delete();
        return back();
    }
}
