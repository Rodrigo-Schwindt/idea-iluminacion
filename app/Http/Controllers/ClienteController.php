<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ClienteController extends Controller
{
    public function index()
    {
        $clientes = Cliente::orderBy('nombre', 'ASC')->get();
        return view('admin.clientes', compact('clientes'));
    }

    public function store(Request $request)
    {
        $cliente = Cliente::find($request->input('id'));

        $data = $request->only([
            'nombre', 'apellido', 'email', 'telefono',
            'direccion', 'codigo_postal', 'rol_id',
            'empresa', 'usuario', 'status'
        ]);

        if ($request->filled('contrasena')) {
            $data['contrasena'] = Hash::make($request->input('contrasena'));
        }

        $cliente->update($data);

        return back()->with('success', 'Cliente actualizado correctamente');
    }

    public function export()
    {
        $clientes = Cliente::orderBy('nombre', 'ASC')->get();

        $roles = [
            1 => 'Arquitecto/a',
            2 => 'Diseñador de Interiores',
            3 => 'Lighting Designer',
            4 => 'Paisajista',
            5 => 'Comercializador',
        ];

        $filename = 'clientes-' . date('Y-m-d-His') . '.csv';
        $handle = fopen('php://temp', 'w');

        fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

        fputcsv($handle, [
            'Nombre',
            'Apellido',
            'Email',
            'Teléfono',
            'Dirección',
            'Código Postal',
            'Empresa',
            'Usuario',
            'Rol',
            'Estado',
            'Fecha Registro',
        ], ';');

        foreach ($clientes as $cliente) {
            fputcsv($handle, [
                $cliente->nombre,
                $cliente->apellido,
                $cliente->email,
                $cliente->telefono,
                $cliente->direccion,
                $cliente->codigo_postal,
                $cliente->empresa,
                $cliente->usuario,
                $roles[$cliente->rol_id] ?? '-',
                $cliente->status ? 'Activo' : 'Inactivo',
                $cliente->created_at ? $cliente->created_at->format('d/m/Y') : '-',
            ], ';');
        }

        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return response($csv)
            ->header('Content-Type', 'text/csv; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }
}
