<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index()
    {
        $productos   = Producto::all();
        return view('admin.productos.index', compact('productos'));  
    }

    public function edit($id)
    {
        $producto   = Producto::find($id);

        if (is_null($producto->opciones)) 
            $producto->opciones = $producto->opciones();
        
        return view('admin.productos.edit', compact('producto'));  
    }

    public function update(Request $request)
    {

        $data               = $request->all();
        $producto           = Producto::find($data['id']);

        if (isset($data['opciones']['hero']['image'])){
            if (is_object($data['opciones']['hero']['image'])) {
                $data['opciones']['hero']['image'] = $data['opciones']['hero']['image']->store('img', 'public');
            }elseif(isset($producto['opciones']['hero']['image'])){
                $data['opciones']['hero']['image'] = $producto['opciones']['hero']['image'];
            }
        }elseif(isset($producto['opciones']['hero']['image'])){
            $data['opciones']['hero']['image'] = $producto['opciones']['hero']['image'];
        }

        if (isset($data['opciones']['section1']['image'])){
            if (is_object($data['opciones']['section1']['image'])) {
                $data['opciones']['section1']['image'] = $data['opciones']['section1']['image']->store('img', 'public');
            }elseif (isset($producto['opciones']['section1']['image'])) {
                $data['opciones']['section1']['image'] = $producto['opciones']['section1']['image'];
            }
        }elseif (isset($producto['opciones']['section1']['image'])) {
            $data['opciones']['section1']['image'] = $producto['opciones']['section1']['image'];
        }
            
            
        if (isset($data['opciones']['section2']['image'])) {
            if (is_object($data['opciones']['section2']['image'])) {
                $data['opciones']['section2']['image'] = $data['opciones']['section2']['image']->store('img', 'public');
            }elseif (isset($producto['opciones']['section2']['image'])) {
                $data['opciones']['section2']['image'] = $producto['opciones']['section2']['image'];
            }  
        }elseif (isset($producto['opciones']['section2']['image'])) {
            $data['opciones']['section2']['image'] = $producto['opciones']['section2']['image'];
        } 
            
                     
        if (isset($data['opciones']['section4']['image'])) {
            if (is_object($data['opciones']['section4']['image'])) {
                $data['opciones']['section4']['image'] = $data['opciones']['section4']['image']->store('img', 'public');
            }elseif (isset($producto['opciones']['section4']['image'])) {
                $data['opciones']['section4']['image'] = $producto['opciones']['section4']['image'];
            }                  
        }elseif (isset($producto['opciones']['section4']['image'])) {
            $data['opciones']['section4']['image'] = $producto['opciones']['section4']['image'];
        } 
            
            
        if (isset($data['opciones']['section5']['image'])) {
            if (is_object($data['opciones']['section5']['image'])) {
                $data['opciones']['section5']['image'] = $data['opciones']['section5']['image']->store('img', 'public');
            }elseif (isset($producto['opciones']['section5']['image'])) {
                $data['opciones']['section5']['image'] = $producto['opciones']['section5']['image'];
            }
        }elseif (isset($producto['opciones']['section5']['image'])) {
            $data['opciones']['section5']['image'] = $producto['opciones']['section5']['image'];
        }
            
            
        if (isset($data['opciones']['section6'])) {
            if (is_object($data['opciones']['section6'])){
                $data['opciones']['section6'] = $data['opciones']['section6']->store('img', 'public');
            }elseif (isset($producto['opciones']['section6'])) {
                $data['opciones']['section6'] = $producto['opciones']['section6'];
            }
        }elseif (isset($producto['opciones']['section6'])) {
            $data['opciones']['section6'] = $producto['opciones']['section6'];
        }
            

        if (isset($data['opciones']['section7'])) {
            if (is_object($data['opciones']['section7'])){
                $data['opciones']['section7'] = $data['opciones']['section7']->store('img', 'public');
            }elseif (isset($producto['opciones']['section7'])) {
                $data['opciones']['section7'] = $producto['opciones']['section7'];
            } 
        }elseif (isset($producto['opciones']['section7'])) {
            $data['opciones']['section7'] = $producto['opciones']['section7'];
        } 
              
        foreach ($data['opciones']['section3'] as $key => $item) {
            if (isset($item['image'])) {
                if (is_object($item['image'])) {
                    $data['opciones']['section3'][$key]['image'] = $item['image']->store('img', 'public');
                }elseif (isset($producto['opciones']['section3'][$key]['image'])) {
                    $data['opciones']['section3'][$key]['image'] = $producto['opciones']['section3'][$key]['image'];
                }
            }elseif (isset($producto['opciones']['section3'][$key]['image'])) {
                $data['opciones']['section3'][$key]['image'] = $producto['opciones']['section3'][$key]['image'];
            }
        }

        $producto->update($data);
        return back();
    }

}
