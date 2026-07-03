<?php

namespace App\Http\Controllers;

use App\Models\Content;
use App\Models\Glosario;
use Illuminate\Http\Request;
use App\Imports\GlosarioImport;
use Maatwebsite\Excel\Facades\Excel;

class BlogController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function notas()
    {
        $section1   = Content::where('section_id', 17)->first() ?? new Content();
        $section2s  = Content::where('section_id', 18)->orderByRaw('`order` IS NULL, `order` ASC')->get();
        return view('admin.blog.notas', compact('section1','section2s'));
    }

    public function crearNota()
    {
        return view('admin.blog.crear-nota');
    }

    public function storeNota(Request $request)
    {
  
        $data = $request->all();
        ($request->input('content5')) 
            ? $data['content5'] = 1
            : $data['content5'] = null;

        ($request->input('content6')) 
            ? $data['content6'] = 1
            : $data['content6'] = null;


        if ($request->hasFile('img1')) 
            $data['img1'] = $request->file('img1')->store('img', 'public');
        if ($request->hasFile('img2')) 
            $data['img2'] = $request->file('img2')->store('img', 'public');
        if ($request->hasFile('img3')) 
            $data['img3'] = $request->file('img3')->store('img', 'public');
        if ($request->hasFile('img4')) 
            $data['img4'] = $request->file('img4')->store('img', 'public');
        
        unset($data['_token']);
        $content = null;

        if ($request->input('id')) {
            $content = Content::find($request->input('id'));
            $content->update($data);
        }else{
            $content = Content::create($data);
        }
        
        return redirect()->route('blog.editarNota', ['id' => $content]);
    }

    public function editarNota($id)
    {
        $nota   = Content::find($id);
        $textos = Content::where('content7',$nota->id)->orderByRaw('`order` IS NULL, `order` ASC')->get();
        return view('admin.blog.editar-nota', compact('nota', 'textos'));
    }

    

    public function agenda()
    {
        $section1   = Content::where('section_id', 19)->first() ?? new Content();
        $section2   = Content::where('section_id', 20)->first() ?? new Content();
        $section3s  = Content::where('section_id', 21)->get();
        $section4   = Content::where('section_id', 22)->first() ?? new Content();
        $section5s  = Content::where('section_id', 23)->get();
        return view('admin.blog.agenda', compact('section1','section2', 'section3s', 'section4', 'section5s'));
    }

    public function videos()
    {
        $section1 = Content::where('section_id', 24)->first() ?? new Content();
        $section2s = Content::where('section_id', 25)->get();
        return view('admin.blog.videos', compact('section1','section2s'));
    }


    public function academia()
    {
        $section1   = Content::where('section_id', 26)->first() ?? new Content();
        $section2   = Content::where('section_id', 27)->first() ?? new Content();
        $section3   = Content::where('section_id', 28)->first() ?? new Content();
        $notas      = Content::where('section_id', 18)->get();
        $glosarios  = Glosario::orderBy('letra')->orderBy('titulo')->get();
        return view('admin.blog.academia', compact('section1','section2', 'section3', 'notas', 'glosarios'));
    }

    public function guardarNotasEnAcademia(Request $request)
    {

        $content        = Content::where('section_id', 28)->first();
        $dataTemporal   = json_decode($content->content1); 
        $dato           = $request->all();

        $key = array_search($dato['contentid'], $dataTemporal);

        if ($dato['content_ckecked'] == 'true') {
            if(!is_numeric($key))
                array_push($dataTemporal, $dato['contentid']);
        }else{
            if(is_numeric($key)){}
                unset($dataTemporal[$key]);
        }

        $dataTemporal = implode(",", $dataTemporal);
        $content->update(['content1' => "[$dataTemporal]"]);
        return response()->json(true, 200);
    }

    public function importarExcel(Request $request)
    {
        $request->validate([
            'excel' => 'required|mimes:xlsx,xls,csv|max:2048'
        ]);

        Excel::import(new GlosarioImport, $request->file('excel'));
        return back()->with('success', 'Glosario importado exitosamente!');
    }

    public function storeGlosario(Request $request)
    {
        $request->validate([
            'letra' => 'required|string|max:5',
            'titulo' => 'required|string|max:255',
            'contenido' => 'nullable|string',
        ]);

        Glosario::create($request->only('letra', 'titulo', 'contenido'));
        return back()->with('success', 'Término creado exitosamente');
    }

    public function updateGlosario(Request $request, $id)
    {
        $request->validate([
            'letra' => 'required|string|max:5',
            'titulo' => 'required|string|max:255',
            'contenido' => 'nullable|string',
        ]);

        $glosario = Glosario::findOrFail($id);
        $glosario->update($request->only('letra', 'titulo', 'contenido'));
        return back()->with('success', 'Término actualizado exitosamente');
    }

    public function destroyGlosario($id)
    {
        Glosario::findOrFail($id)->delete();
        return back()->with('success', 'Término eliminado');
    }

    public function exportPlantillaGlosario()
    {
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="plantilla_glosario.csv"',
        ];

        $callback = function () {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF)); // BOM UTF-8
            fputcsv($file, ['letra', 'titulo', 'contenido'], ';');
            fputcsv($file, ['A', 'Ejemplo título', 'Definición del término de ejemplo'], ';');
            fputcsv($file, ['B', 'Otro ejemplo', 'Otra definición de ejemplo'], ';');
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
