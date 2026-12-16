<?php

namespace App\Http\Controllers;

use App\Support\ImagenFicha;
use App\Models\Local;
use App\Models\Cliente;
use App\Models\Content;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Glosario;
use App\Models\Provincia;
use App\Models\Inspiration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;


class PageController extends Controller
{
   public function index()
   {
      $seccion1 = Content::where('section_id', 1)->orderBy('id')->first();
      $seccion2 = Content::where('section_id', 2)->orderBy('id')->first();
      $seccion3 = Content::where('section_id', 3)->orderBy('id')->first();
      $seccion4 = Content::where('section_id', 4)->first() ?? new Content();
      $seccion5 = Content::where('section_id', 5)->first() ?? new Content();

      $baseSections = collect([$seccion1, $seccion2, $seccion3])->filter();
      $baseIds = $baseSections->pluck('id')->values();

      $extraSections = Content::where('section_id', 1)
         ->when($baseIds->isNotEmpty(), fn($q) => $q->whereNotIn('id', $baseIds))
         ->orderByRaw('`order` IS NULL, `order` ASC')
         ->orderBy('id')
         ->get();

      $sections = $baseSections
         ->merge($extraSections)
         ->values();

      $blog = Content::where('section_id', 18)->whereNotNull('content6')->orderByRaw('`order` IS NULL, `order` ASC')->first();

      if ($blog)
         $textos = Content::where('content7', $blog->id)->get();
      else
         $textos = [];

      return view('index', compact('sections', 'seccion4', 'seccion5', 'blog', 'textos'));
   }

   public function quienesSomos()
   {
      $section1 = Content::where('section_id', 7)->first();
      $section2s = Content::where('section_id', 8)->get();
      $section3 = Content::where('section_id', 9)->first();
      $section4 = Content::where('section_id', 10)->first();
      $section5 = Content::where('section_id', 11)->first();
      $section6s = Content::where('section_id', 12)->get();
      $section7 = Content::where('section_id', 13)->first();

      return view('quienes_somos', compact('section1','section2s','section3','section4','section5','section6s','section7'));
   }

   public function contacto()
   {
      $section1   = Content::where('section_id', 29)->first();
      $section2   = Content::where('section_id', 30)->first();
      $section3   = Content::where('section_id', 31)->first();
      return view('contacto', compact('section1','section2', 'section3'));
   }

   public function dondeComprar(Request $request)
   {
      $section1      = Content::where('section_id', 97)->first();
      $section2      = Content::where('section_id', 98)->first();
      $locales       = Local::all();
      $codigosPostales = $locales->pluck('codigo_postal')->unique();
      $provincias    = Provincia::orderBy('nombre', 'ASC')->get();

      return view('donde_comprar', compact('section1', 'section2', 'locales', 'provincias', 'codigosPostales'));
   }

   public function solicitaTuCuentaProfesional()
   {
      if (Auth::guard('cliente')->check()) 
         return redirect()->route('index');
      
      $section1   = Content::where('section_id', 34)->first();
      return view('solicita_tu_cuenta_profesional', compact('section1'));
   }

   public function configuracion()
   {
      $cliente = Auth::guard('cliente')->user();
      return view('configuracion', compact('cliente'));
   }

   public function actualizarCuenta(Request $request)
   {
      $cliente = Cliente::find(Auth::guard('cliente')->user()->id);
      $data    = $request->only(['nombre','apellido','email','telefono','direccion','codigo_postal','rol_id','empresa']);

      $request->validate([
        'password' => 'confirmed',
      ], [
         'password.confirmed' => 'Contrasena no coincide'
      ]);
 
      if ($request->contrasena) {
         if (!Hash::check($request->contrasena, $cliente->contrasena)) {
            return back()->withErrors([
                  'password' => 'ContraseÃƒÆ’Ã‚Â±a incorrecta.'
            ])->onlyInput('password');
         }
      }

      if ($request->password) 
         $data['contrasena'] = Hash::make($request->password);
      
      $cliente->update($data);
      return back();
   }

   public function eliminarCliente(Request $request)
   {
      $cliente = Cliente::find(Auth::guard('cliente')->user()->id);
      $request->session()->invalidate();
      $request->session()->regenerateToken();
      $cliente->update(['status' => 0]);
      return redirect()->route('index'); 
   }

   public function miPerfil(Request $request)
   {
       $cliente = Auth::guard('cliente')->user();
       $section = Content::where('section_id', 35)->first();
       $section1 = Content::where('section_id', 36)->first();
       $section2 = Content::where('section_id', 37)->first();
       $section3 = Content::where('section_id', 38)->first();
       $section4 = Content::where('section_id', 39)->first();
       $section->content1 = str_replace('[user]', $cliente->nombre, $section->content1);
       $misProyectos = Content::where('content7', $cliente->id)->where('section_id', 90)->get();
       $bannerProyectos = Content::where('section_id', 44)->first() ?? new Content();

       $folders = \App\Models\Folder::where('cliente_id', $cliente->id)
           ->withCount(['products', 'contents', 'inspirations'])
           ->orderBy('order', 'ASC')
           ->get();
   
       $query = Product::where('is_active', true)->with('images');
       
       if ($request->filled('nombre')) {
           $query->where(function($q) use ($request) {
               $q->where('name', 'like', "%{$request->nombre}%")
                 ->orWhere('code', 'like', "%{$request->nombre}%")
                 ->orWhere('custom_title', 'like', "%{$request->nombre}%");
           });
       }
       
       if ($request->filled('articulo')) {
           $query->where('code', 'like', "%{$request->articulo}%");
       }
       
       if ($request->filled('tipo_uso')) {
           $query->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(pimcore_data, '$.use')) = ?", [$request->tipo_uso]);
       }
       
       if ($request->filled('color')) {
           $query->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(pimcore_data, '$.color')) = ?", [$request->color]);
       }
       
       $products = $query->paginate(20);
       
       $tiposUso = Product::where('is_active', true)
           ->get()
           ->pluck('pimcore_data')
           ->pluck('use')
           ->filter()
           ->unique()
           ->sort()
           ->values();
       
       $colores = Product::where('is_active', true)
           ->get()
           ->pluck('pimcore_data')
           ->pluck('color')
           ->filter()
           ->unique()
           ->sort()
           ->values();
   
       $downloads = $cliente->downloads()
            ->where('downloads.is_active', true)
            ->where(function ($query) {
                $query->whereNull('downloads.expires_at')
                    ->orWhere('downloads.expires_at', '>', now());
            })
            ->orderBy('downloads.created_at', 'desc')
            ->paginate(10, ['*'], 'downloads_page')
            ->withQueryString()
            ->fragment('tabs-3');
   
       return view('mi_perfil', compact(
           'cliente',
           'section',
           'section1',
           'section2',
           'section3',
           'section4',
           'misProyectos',
           'bannerProyectos',
           'folders',
           'products',
           'tiposUso',
           'colores',
           'downloads'
       ));
   }

   public function procesoCompra(Request $request)
   {
       $query = Product::where('is_active', true)->with('images');
       
       if ($request->filled('nombre')) {
           $query->where(function($q) use ($request) {
               $q->where('name', 'like', "%{$request->nombre}%")
                 ->orWhere('code', 'like', "%{$request->nombre}%")
                 ->orWhere('custom_title', 'like', "%{$request->nombre}%");
           });
       }
       
       if ($request->filled('articulo')) {
           $query->where('code', 'like', "%{$request->articulo}%");
       }
       
       if ($request->filled('tipo_uso')) {
           $query->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(pimcore_data, '$.use')) = ?", [$request->tipo_uso]);
       }
       
       if ($request->filled('color')) {
           $query->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(pimcore_data, '$.color')) = ?", [$request->color]);
       }
       
       $products = $query->paginate(20);
       
       $tiposUso = Product::where('is_active', true)
           ->get()
           ->pluck('pimcore_data')
           ->pluck('use')
           ->filter()
           ->unique()
           ->sort()
           ->values();
       
       $colores = Product::where('is_active', true)
           ->get()
           ->pluck('pimcore_data')
           ->pluck('color')
           ->filter()
           ->unique()
           ->sort()
           ->values();
       
       $cliente = Auth::guard('cliente')->user();
       $cartItems = collect();
       $subtotal = 0;
       $totalDescuento = 0;
       $subtotalConDescuento = 0;
       $iva = 0;
       $total = 0;
       $orders = collect();
       $invoices = collect();
       $carritoContent = null;
       
       if ($cliente) {
           $cartItems = \App\Models\CartItem::with('product.images')
               ->where('cliente_id', $cliente->id)
               ->get();
           
           $subtotal = $cartItems->sum('subtotal');
           $totalDescuento = $cartItems->sum('discount_amount');
           $subtotalConDescuento = $subtotal - $totalDescuento;
           $iva = $subtotalConDescuento * 0.21;
           $total = $subtotalConDescuento + $iva;
           
           $orders = \App\Models\Order::with('items')
               ->where('cliente_id', $cliente->id)
               ->orderBy('created_at', 'desc')
               ->get();
           
           $invoices = \App\Models\Invoice::where('cliente_id', $cliente->id)
               ->orderBy('invoice_date', 'desc')
               ->get();
           
           $carritoContent = \App\Models\CarritoContent::with([
               'entregas' => fn($q) => $q->where('visible', 1)->orderBy('orden'),
               'formasPago' => fn($q) => $q->where('visible', 1)->orderBy('orden')
           ])->first();
       }
       
       return view('proceso_compra', compact(
           'products', 
           'tiposUso', 
           'colores', 
           'cartItems', 
           'subtotal', 
           'totalDescuento', 
           'subtotalConDescuento', 
           'iva', 
           'total',
           'orders',
           'invoices',
           'carritoContent'
       ));
   }
   public function blog()
   {
      $nota1 = Content::where('section_id', 17)->first();
      $nota2 = Content::where('section_id', 18)->where('content5', 1)->first();
      $nota3 = Content::where('section_id', 18)->whereNull('content5')->orderByRaw('`order` IS NULL, `order` ASC')->get();

      $nota3->map(function(Content $nota){
         $nota->textos = Content::where('content7', $nota->id)->orderByRaw('`order` IS NULL, `order` ASC')->get();
         return $nota;
      });

      $agenda1 = Content::where('section_id', 19)->first();
      $agenda2 = Content::where('section_id', 20)->first();
      $agenda3 = Content::where('section_id', 21)->orderByRaw('`order` IS NULL, `order` ASC')->get();
      $agenda4 = Content::where('section_id', 22)->first();
      $agenda5 = Content::where('section_id', 23)->orderByRaw('`order` IS NULL, `order` ASC')->get();

      $video1 = Content::where('section_id', 24)->first();
      $video2 = Content::where('section_id', 25)->orderByRaw('`order` IS NULL, `order` ASC')->get();

      $academia1 = Content::where('section_id', 26)->first();
      $academia2 = Content::where('section_id', 27)->first();
      $academia3s = [];

      foreach (json_decode(Content::where('section_id', 28)->first()->content1) as $key => $value)
         $academia3s[] = Content::find($value);


      $glosario = Glosario::orderBy('letra')
         ->orderBy('titulo')
         ->get()
         ->groupBy('letra');
      
      $colecciones   = $glosario->chunk(ceil($glosario->count() / 3));
      $glosario     =  $colecciones->pad(3, collect()); 
  
      return view('blog', compact('nota1','nota2','nota3', 'agenda1','agenda2','agenda3','agenda4','agenda5', 'video1', 'video2', 'academia1', 'academia2', 'academia3s', 'glosario'));
   }

   public function inspiracion(){
      return view('inspiracion');
   }

public function proyectos(Request $request)
{
    $proyecto = Content::where('section_id', 78)->first();
    
    $query = Content::where('section_id', 90);
    
    if ($request->has('tipo') && !empty($request->tipo)) {
        $query->where('tipo', $request->tipo);
    }
    
    if ($request->has('producto') && !empty($request->producto)) {
        $query->whereHas('productCategories.products', function($q) use ($request) {
            $q->where('products.id', $request->producto);
        });
    }
    
    $orden = $request->input('orden');

    $proyectos = in_array($orden, ['asc', 'desc'], true)
        ? $query->orderBy('created_at', $orden)->orderBy('id', $orden)->get()
        : $query->get()->sortBy(function($proyecto) {
            if (is_null($proyecto->order) || $proyecto->order === '') {
                return 'zzzzz';
            }
            return strtoupper($proyecto->order);
        })->values();
    
    $proyectoDestacados = Content::where('section_id', 90)
        ->where('content5', 1)
        ->get()
        ->sortBy(function($proyecto) {
            if (is_null($proyecto->order) || $proyecto->order === '') return 'zzzzz';
            return strtoupper($proyecto->order);
        })->values();
    
    $tipos = Content::where('section_id', 90)
        ->whereNotNull('tipo')
        ->distinct()
        ->pluck('tipo')
        ->sort()
        ->values();
    
    $categoryIds = \App\Models\ProductCategory::whereHas('contents', function($q) {
        $q->where('section_id', 90);
    })->pluck('id');
    
    $productos = \App\Models\Product::whereIn('product_category_id', $categoryIds)
        ->where('is_active', true)
        ->padres()
        ->orderBy('name', 'ASC')
        ->get();
    
    return view('proyectos', compact('proyecto', 'proyectos', 'proyectoDestacados', 'tipos', 'productos'));
}

public function proyecto($id = null)
{
    $section1 = Content::where('id', $id)->where('section_id', 90)->first();
    abort_unless($section1, 404);
    $section2 = Content::where('proyecto_id', $id)->where('section_id', 91)->first();
    $section3 = Content::where('proyecto_id', $id)->where('section_id', 92)->first();
    $section4s = Content::where('proyecto_id', $id)->where('section_id', 93)->get();
    $section5s = Content::where('proyecto_id', $id)->where('section_id', 94)->get();
    $section6 = Content::where('proyecto_id', $id)->where('section_id', 95)->first();
    $proyecto = Content::where('section_id', 78)->first();
    
    $productos = collect();

    if ($section1) {
        $categoryIds = $section1->productCategories()->pluck('product_categories.id');

        $allParents = Product::whereIn('product_category_id', $categoryIds)
            ->where('is_active', true)
            ->padres()
            ->with(['images', 'galleryImages'])
            ->get();

        $allChildren = Product::whereIn('product_category_id', $categoryIds)
            ->where('is_active', true)
            ->whereNotNull('codigo_agrupa')
            ->get();

        $childrenByFolder = $allChildren->groupBy('product_folder');

        $allParents->each(function($parent) use ($childrenByFolder) {
            $folder = $parent->product_folder;
            $firstChild = $folder ? ($childrenByFolder[$folder] ?? collect())->first() : null;
            $parent->first_child_id = $firstChild ? $firstChild->id : $parent->id;
        });

        $productos = $this->agruparPadresPorAbuelo($allParents)->sortBy('name')->take(10)->values();
    }
    
    return view('proyecto', compact('section1','section2','section3','section4s','section5s','section6', 'proyecto', 'productos'));
}
public function filterProductsAjax(Request $request)
{
    $products = Product::where('is_active', true)
        ->variantes()
        ->with('images')
        ->get()
        ->map(function($product) {
            $product->morfologia = $this->getMorfologia($product->pimcore_data['dimensions'] ?? '');
            return $product;
        });

    if ($request->filled('uso')) {
        $uso = trim((string)$request->uso);
        $products = $products->filter(function ($p) use ($uso) {
            $value = trim((string)($p->pimcore_data['use'] ?? ''));
            return $value !== '' && mb_strtolower($value) === mb_strtolower($uso);
        })->values();
    }

    if ($request->filled('aplicaciones')) {
        $aplicacion = trim((string)$request->aplicaciones);
        $products = $products->filter(function ($p) use ($aplicacion) {
            $cat = preg_replace('/^\d+\s+/', '', (string)($p->category ?? ''));
            return $cat !== '' && mb_strtolower($cat) === mb_strtolower($aplicacion);
        })->values();
    }

    if ($request->filled('power')) {
        $power = trim((string)$request->power);
        $products = $products->filter(fn($p) => (string)($p->pimcore_data['power'] ?? '') === $power)->values();
    }

    if ($request->filled('ip')) {
        $ip = trim((string)$request->ip);
        $products = $products->filter(fn($p) => (string)($p->pimcore_data['ipValue'] ?? '') === $ip)->values();
    }

    if ($request->filled('colorK')) {
        $colorK = trim((string)$request->colorK);
        $products = $products->filter(fn($p) => (string)($p->pimcore_data['colorK'] ?? '') === $colorK)->values();
    }

    if ($request->filled('morfologia')) {
        $morfologia = trim((string)$request->morfologia);
        $products = $products->filter(fn($p) => (string)($p->morfologia ?? '') === $morfologia)->values();
    }

    $availableFilters = [
        'uso' => [],
        'aplicaciones' => [],
        'power' => [],
        'ip' => [],
        'colorK' => [],
        'morfologia' => [],
        'voltage' => [],
        'ikValue' => [],
    ];

    foreach ($products as $p) {
        $d = $p->pimcore_data ?? [];
        if (isset($d['use'])) {
            $u = ucfirst(trim($d['use']));
            if (stripos($u, 'Interno') === false && !in_array($u, $availableFilters['uso'])) {
                $availableFilters['uso'][] = $u;
            }
        }
        if ($p->category) {
            $cat = preg_replace('/^\d+\s+/', '', $p->category);
            if (!in_array($cat, $availableFilters['aplicaciones'])) {
                $availableFilters['aplicaciones'][] = $cat;
            }
        }
        if (isset($d['power']) && !in_array($d['power'], $availableFilters['power'])) {
            $availableFilters['power'][] = $d['power'];
        }
        if (isset($d['ipValue']) && !in_array($d['ipValue'], $availableFilters['ip'])) {
            $availableFilters['ip'][] = $d['ipValue'];
        }
        if (isset($d['colorK']) && !in_array($d['colorK'], $availableFilters['colorK'])) {
            $availableFilters['colorK'][] = $d['colorK'];
        }
        if ($p->morfologia && $p->morfologia !== 'N/A' && !in_array($p->morfologia, $availableFilters['morfologia'])) {
            $availableFilters['morfologia'][] = $p->morfologia;
        }
    }

    sort($availableFilters['uso']);
    sort($availableFilters['aplicaciones']);
    sort($availableFilters['power'], SORT_NUMERIC);
    sort($availableFilters['ip']);
    sort($availableFilters['colorK'], SORT_NUMERIC);
    sort($availableFilters['morfologia']);

    return response()->json([
        'products' => $products,
        'availableFilters' => $availableFilters,
    ]);
}

public function comparador(Request $request)
{
    $section1 = Content::where('section_id', 32)->first();
    $section2 = Content::where('section_id', 33)->first();
    
    $allProducts = Product::where('is_active', true)
        ->variantes()
        ->with('images')
        ->get()
        ->map(function($product) {
            $product->morfologia = $this->getMorfologia($product->pimcore_data['dimensions'] ?? '');
            return $product;
        });
    
    $morfologias = $allProducts->pluck('morfologia')->unique()->filter(fn($m) => $m !== 'N/A')->sort()->values();
    
    $filterOptions = [
        'uso' => [],
        'aplicaciones' => [],
        'power' => [],
        'ip' => [],
        'colorK' => [],
        'morfologia' => $morfologias->toArray(),
    ];

    foreach ($allProducts as $product) {
        $data = $product->pimcore_data;

        if (isset($data['use'])) {
            $uso = trim($data['use']);
            if (stripos($uso, 'Interno') !== false) {
                $uso = null;
            }
            if ($uso) {
                $uso = ucfirst($uso);
                if (!in_array($uso, $filterOptions['uso'])) {
                    $filterOptions['uso'][] = $uso;
                }
            }
        }

        if ($product->category) {
            $cat = preg_replace('/^\d+\s+/', '', $product->category);
            if (!in_array($cat, $filterOptions['aplicaciones'])) {
                $filterOptions['aplicaciones'][] = $cat;
            }
        }

        if (isset($data['power']) && !in_array($data['power'], $filterOptions['power'])) {
            $filterOptions['power'][] = $data['power'];
        }

        if (isset($data['ipValue']) && !in_array($data['ipValue'], $filterOptions['ip'])) {
            $filterOptions['ip'][] = $data['ipValue'];
        }

        if (isset($data['colorK']) && !in_array($data['colorK'], $filterOptions['colorK'])) {
            $filterOptions['colorK'][] = $data['colorK'];
        }
    }

    foreach ($filterOptions as $key => $values) {
        if ($key === 'power' || $key === 'colorK') {
            sort($filterOptions[$key], SORT_NUMERIC);
        } else {
            sort($filterOptions[$key]);
        }
    }
    
    $perPage = 20;
    $currentPage = $request->get('page', 1);
    
    $products = new \Illuminate\Pagination\LengthAwarePaginator(
        $allProducts->forPage($currentPage, $perPage),
        $allProducts->count(),
        $perPage,
        $currentPage,
        ['path' => $request->url(), 'query' => $request->query()]
    );
    
    $category = null;
    $categoryProducts = $products;
    $inspirations = collect(); 
    
    $proyectos = Content::where('section_id', 90)
        ->with('productCategories')
        ->get()
        ->map(function($proyecto) {
            return [
                'id' => $proyecto->id,
                'nombre' => $proyecto->content1,
                'img1' => $proyecto->img1 ? asset($proyecto->img1) : null,
                'product_category_ids' => $proyecto->productCategories->pluck('id')->toArray()
            ];
        });
    
    $randomProducts = $allProducts->shuffle()->take(3)->values();

    return view('comparador', compact('section1', 'section2', 'products', 'filterOptions', 'category', 'categoryProducts', 'inspirations', 'proyectos', 'randomProducts'));
}

public function productosGrupo(Request $request, $id)
{
    $grupo = Product::where('is_active', true)->findOrFail($id);

    if (!$grupo->isPadre() || !$this->esNodoDeListado($grupo)) {
        return redirect(url('/producto/' . $grupo->id));
    }

    $consulta = $this->consultaDeFiltros($request);
    $sufijo = $consulta !== '' ? '?' . $consulta : '';
    $foldersCoincidentes = null;
    $padresCoincidentes = collect();

    if ($consulta !== '') {
        $padresCoincidentes = Product::where('is_active', true)
            ->whereIn('id', $this->idsPadresFiltrados($request))
            ->whereNotNull('product_folder')
            ->orderBy('name')
            ->get();
        $foldersCoincidentes = $padresCoincidentes->pluck('product_folder')->unique()->values();
    }

    $hijos = Product::where('is_active', true)
        ->padres()
        ->where('abuelo_folder', $grupo->product_folder)
        ->with(['images', 'galleryImages'])
        ->get()
        ->when($foldersCoincidentes !== null, fn ($hijos) => $hijos->filter(
            fn ($hijo) => $foldersCoincidentes->contains(
                fn ($folder) => $folder === $hijo->product_folder || str_starts_with($folder, $hijo->product_folder . '/')
            )
        ))
        ->sort(function ($a, $b) {
            $ordenA = (string) $a->sort_order;
            $ordenB = (string) $b->sort_order;

            if (($ordenA === '') !== ($ordenB === '')) {
                return $ordenA === '' ? 1 : -1;
            }

            if ($ordenA !== $ordenB) {
                return [strlen($ordenA), $ordenA] <=> [strlen($ordenB), $ordenB];
            }

            return strnatcasecmp((string) $a->display_title, (string) $b->display_title);
        })
        ->values()
        ->each(function ($hijo) use ($foldersCoincidentes, $padresCoincidentes) {
            $origen = $foldersCoincidentes === null
                ? $hijo
                : ($padresCoincidentes->first(
                    fn ($padre) => $padre->product_folder === $hijo->product_folder || str_starts_with($padre->product_folder, $hijo->product_folder . '/')
                ) ?? $hijo);

            $hijo->first_child_id = $this->primerArticuloId($origen);
        });

    $this->marcarTarjetasDeListado($hijos, $consulta);

    $migas = collect([['titulo' => $grupo->display_title, 'url' => null]]);
    $ruta = \App\Support\ProductHierarchy::rutaPadre($grupo->product_folder);

    while ($ruta !== null) {
        $ancestro = Product::where('is_active', true)
            ->whereNull('codigo_agrupa')
            ->where('product_folder', $ruta)
            ->first();

        if (!$ancestro) {
            break;
        }

        $migas->prepend(['titulo' => $ancestro->display_title, 'url' => url('/productos/' . $ancestro->id) . $sufijo]);
        $ruta = \App\Support\ProductHierarchy::rutaPadre($ruta);
    }

    $migas->prepend(['titulo' => 'Productos', 'url' => url('/productos') . $sufijo]);

    $products = new \Illuminate\Pagination\LengthAwarePaginator(
        $hijos,
        $hijos->count(),
        max(1, $hijos->count()),
        1,
        ['path' => url('/productos/' . $grupo->id)]
    );

    return view('productos', [
        'products' => $products,
        'filters' => [],
        'showParents' => true,
        'hasFilters' => false,
        'grupo' => $grupo,
        'migas' => $migas,
        'grupoFiltrado' => $consulta !== '',
        'urlGrupoSinFiltros' => url('/productos/' . $grupo->id),
    ]);
}

public function productos(Request $request)
{
    $hasFilters = $this->hasActiveProductFilters($request);
    $busqueda = trim((string) $request->input('buscar', ''));
    $busqueda = mb_strlen($busqueda) >= 2 ? $busqueda : '';

    if ($busqueda !== '' && !$hasFilters && !$request->ajax()) {
        $termino = mb_strtolower($busqueda);
        $familias = collect($this->getFilters()['familias'])
            ->filter(fn($familia) => str_starts_with(mb_strtolower((string) $familia), $termino))
            ->values();

        if ($familias->isNotEmpty()) {
            return redirect(url('/productos').'?'.preg_replace('/%5B\d+%5D/', '%5B%5D', http_build_query(['familias' => $familias->all()])));
        }
    }

    $showParents = !$hasFilters && $busqueda === '';
    $filters = $hasFilters ? $this->getDynamicProductFilters($request) : $this->getFilters();
    $perPage = 21;
    $currentPage = $request->ajax() ? max(1, (int) $request->get('page', 1)) : 1;

    if ($showParents) {
        $allParents = Product::where('is_active', true)
            ->raices()
            ->with(['images', 'galleryImages'])
            ->get();

        $allChildren = Product::where('is_active', true)
            ->whereNotNull('codigo_agrupa')
            ->get();

        $childrenByFolder = $allChildren->groupBy('product_folder');

        $contenedoresPorAbuelo = Product::where('is_active', true)
            ->padres()
            ->whereNotNull('abuelo_folder')
            ->orderBy('name', 'asc')
            ->get()
            ->groupBy('abuelo_folder');

        $resolverPrimerNieto = function($nodo) use (&$resolverPrimerNieto, $childrenByFolder, $contenedoresPorAbuelo, &$visitados) {
            $folder = $nodo->product_folder;

            if (!$folder || isset($visitados[$folder])) {
                return $nodo->id;
            }

            $visitados[$folder] = true;

            $primerHijo = ($childrenByFolder[$folder] ?? collect())->first();

            if ($primerHijo) {
                return $primerHijo->id;
            }

            $siguiente = ($contenedoresPorAbuelo[$folder] ?? collect())->first();

            return $siguiente ? $resolverPrimerNieto($siguiente) : $nodo->id;
        };

        $allParents->each(function($parent) use ($resolverPrimerNieto, &$visitados) {
            $visitados = [];
            $parent->first_child_id = $resolverPrimerNieto($parent);
        });

        $this->marcarTarjetasDeListado($allParents);

        $withOrder = $allParents->filter(fn($p) => !empty($p->sort_order))
            ->sortBy([
                fn($a, $b) => strlen($a->sort_order) <=> strlen($b->sort_order),
                fn($a, $b) => strcmp($a->sort_order, $b->sort_order),
            ])->values();

        $withoutOrder = $allParents->filter(fn($p) => empty($p->sort_order));

        $parentsByFamilyName = $withoutOrder->groupBy('family_name');

        $firstOfEachFamily = collect();
        $restOfFamilies = collect();

        foreach ($parentsByFamilyName->sortKeys() as $familyParents) {
            $sorted = $familyParents->sortBy('name');
            $firstOfEachFamily->push($sorted->first());
            foreach ($sorted->slice(1) as $p) {
                $restOfFamilies->push($p);
            }
        }

        $mixedParents = $withOrder->merge($firstOfEachFamily->merge($restOfFamilies));

        $currentItems = $mixedParents->slice(($currentPage - 1) * $perPage, $perPage)->values();

        $products = new \Illuminate\Pagination\LengthAwarePaginator(
            $currentItems,
            $mixedParents->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

    } else {
        $allParentIds = $this->idsPadresFiltrados($request);

        $allProducts = $this->agruparPadresPorAbuelo(
            Product::where('is_active', true)
                ->whereIn('id', $allParentIds)
                ->with(['images', 'galleryImages'])
                ->get()
        );

        $this->marcarTarjetasDeListado($allProducts, $this->consultaDeFiltros($request));

        $currentItems = $allProducts->slice(($currentPage - 1) * $perPage, $perPage)->values();

        $products = new \Illuminate\Pagination\LengthAwarePaginator(
            $currentItems,
            $allProducts->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );
    }

    if ($request->ajax()) {
        return response()->json([
            'products_html' => view('partials.products-grid-content', compact('products', 'showParents'))->render(),
            'products_pagination_html' => $products->total() > 0 ? view('partials.products-pagination', compact('products'))->render() : '',
            'filters_html' => view('partials.products-filters', compact('filters', 'showParents', 'hasFilters'))->render(),
            'show_parents' => $showParents,
        ]);
    }

    return view('productos', compact('products', 'filters', 'showParents', 'hasFilters'));
}
public function carrito()
{
    $cliente = Auth::guard('cliente')->user();
    
    if (!$cliente) {
        return redirect()->route('login')->with('error', 'Debes iniciar sesiÃƒÆ’Ã‚Â³n');
    }

    $cartItems = \App\Models\CartItem::with('product.images')
        ->where('cliente_id', $cliente->id)
        ->get();

    $subtotal = $cartItems->sum('subtotal');
    $totalDescuento = $cartItems->sum('discount_amount');
    $subtotalConDescuento = $subtotal - $totalDescuento;
    $iva = $subtotalConDescuento * 0.21;
    $total = $subtotalConDescuento + $iva;

    $carritoContent = \App\Models\CarritoContent::with([
        'entregas' => fn($q) => $q->where('visible', 1)->orderBy('orden'),
        'formasPago' => fn($q) => $q->where('visible', 1)->orderBy('orden')
    ])->first();

    return view('carrito', compact('cartItems', 'subtotal', 'totalDescuento', 'subtotalConDescuento', 'iva', 'total', 'carritoContent'));
}

   private function productFilterRequestKeys(): array
   {
      return ['uso', 'aplicaciones', 'temperatura_color', 'potencias', 'ip', 'familias', 'voltaje', 'ik'];
   }

   private function emptyProductFilters(): array
   {
      return [
         'uso' => [],
         'aplicaciones' => [],
         'temperaturas' => [],
         'potencias' => [],
         'ip' => [],
         'familias' => [],
         'voltaje' => [],
         'ik' => [],
      ];
   }

   private function powerFilterOptions(): array
   {
      return [
         'inferior_4w' => 'Inferior a 4w',
         '5_10w' => 'Entre 5 y 10w',
         '11_18w' => 'Entre 11 y 18w',
         'superior_19w' => 'Superior a 19w',
      ];
   }

   private function selectedProductFilterValues(Request $request, string $key): array
   {
      return array_values(array_filter((array) $request->input($key, []), function ($value) {
         return $value !== null && $value !== '';
      }));
   }

   private function hasActiveProductFilters(Request $request, array $ignoredKeys = []): bool
   {
      foreach ($this->productFilterRequestKeys() as $key) {
         if (in_array($key, $ignoredKeys, true)) {
            continue;
         }

         if (!empty($this->selectedProductFilterValues($request, $key))) {
            return true;
         }
      }

      return false;
   }

   private function applyProductFilters($query, Request $request, array $ignoredKeys = []): void
   {
      if (!in_array('uso', $ignoredKeys, true)) {
         $usos = $this->selectedProductFilterValues($request, 'uso');
         if (!empty($usos)) {
            $query->where(function ($inner) use ($usos) {
               foreach ($usos as $uso) {
                  $inner->orWhereRaw("JSON_UNQUOTE(JSON_EXTRACT(pimcore_data, '$.use')) = ?", [$uso]);
               }
            });
         }
      }

      if (!in_array('aplicaciones', $ignoredKeys, true)) {
         $aplicaciones = $this->selectedProductFilterValues($request, 'aplicaciones');
         if (!empty($aplicaciones)) {
            $query->whereIn('category', $aplicaciones);
         }
      }

      if (!in_array('temperatura_color', $ignoredKeys, true)) {
         $temperaturas = $this->selectedProductFilterValues($request, 'temperatura_color');
         if (!empty($temperaturas)) {
            $query->where(function ($inner) use ($temperaturas) {
               foreach ($temperaturas as $temp) {
                  $inner->orWhereRaw("JSON_UNQUOTE(JSON_EXTRACT(pimcore_data, '$.colorK')) = ?", [$temp]);
               }
            });
         }
      }

      if (!in_array('potencias', $ignoredKeys, true)) {
         $potencias = $this->selectedProductFilterValues($request, 'potencias');
         if (!empty($potencias)) {
            $query->where(function ($inner) use ($potencias) {
               foreach ($potencias as $potencia) {
                  switch ($potencia) {
                     case 'inferior_4w':
                        $inner->orWhereRaw("CAST(JSON_UNQUOTE(JSON_EXTRACT(pimcore_data, '$.power')) AS DECIMAL) < 4");
                        break;
                     case '5_10w':
                        $inner->orWhereRaw("CAST(JSON_UNQUOTE(JSON_EXTRACT(pimcore_data, '$.power')) AS DECIMAL) BETWEEN 5 AND 10");
                        break;
                     case '11_18w':
                        $inner->orWhereRaw("CAST(JSON_UNQUOTE(JSON_EXTRACT(pimcore_data, '$.power')) AS DECIMAL) BETWEEN 11 AND 18");
                        break;
                     case 'superior_19w':
                        $inner->orWhereRaw("CAST(JSON_UNQUOTE(JSON_EXTRACT(pimcore_data, '$.power')) AS DECIMAL) > 19");
                        break;
                  }
               }
            });
         }
      }

      if (!in_array('ip', $ignoredKeys, true)) {
         $ips = $this->selectedProductFilterValues($request, 'ip');
         if (!empty($ips)) {
            $query->where(function ($inner) use ($ips) {
               foreach ($ips as $ip) {
                  $inner->orWhereRaw("JSON_UNQUOTE(JSON_EXTRACT(pimcore_data, '$.ipValue')) = ?", [$ip]);
               }
            });
         }
      }

      if (!in_array('familias', $ignoredKeys, true)) {
         $selectedFamilies = $this->selectedProductFilterValues($request, 'familias');
         if (!empty($selectedFamilies)) {
            $this->applyProductFamilyFilter($query, $selectedFamilies);
         }
      }

      if (!in_array('voltaje', $ignoredKeys, true)) {
         $voltajes = $this->selectedProductFilterValues($request, 'voltaje');
         if (!empty($voltajes)) {
            $query->where(function ($inner) use ($voltajes) {
               foreach ($voltajes as $voltaje) {
                  $inner->orWhereRaw("JSON_UNQUOTE(JSON_EXTRACT(pimcore_data, '$.voltage')) = ?", [$voltaje]);
               }
            });
         }
      }

      if (!in_array('ik', $ignoredKeys, true)) {
         $iks = $this->selectedProductFilterValues($request, 'ik');
         if (!empty($iks)) {
            $query->where(function ($inner) use ($iks) {
               foreach ($iks as $ik) {
                  $inner->orWhereRaw("JSON_UNQUOTE(JSON_EXTRACT(pimcore_data, '$.ikValue')) = ?", [$ik]);
               }
            });
         }
      }
   }

   private function folderRaiz(?string $productFolder, $contenedores): ?string
   {
      $actual = $productFolder;
      $visitados = [];

      while ($actual && !isset($visitados[$actual])) {
         $visitados[$actual] = true;
         $nodo = $contenedores[$actual] ?? null;

         if (!$nodo || !$nodo->abuelo_folder) {
            return $actual;
         }

         $actual = $nodo->abuelo_folder;
      }

      return $actual;
   }

   private function esNodoDeListado(Product $nodo): bool
   {
      return $nodo->product_folder !== null
         && Product::where('is_active', true)
            ->whereNull('codigo_agrupa')
            ->where('is_abuelo', true)
            ->where('abuelo_folder', $nodo->product_folder)
            ->exists();
   }

   private function idsPadresFiltrados(Request $request)
   {
      $ids = $this->hasActiveProductFilters($request) ? $this->getMatchingParentIds($request) : null;
      $busqueda = trim((string) $request->input('buscar', ''));

      if (mb_strlen($busqueda) >= 2) {
         $idsBusqueda = $this->idsPadresPorTexto($busqueda);
         $ids = $ids === null ? $idsBusqueda : $ids->intersect($idsBusqueda)->values();
      }

      return $ids ?? collect();
   }

   private function consultaDeFiltros(Request $request): string
   {
      $parametros = [];

      foreach ($this->productFilterRequestKeys() as $clave) {
         $valores = $this->selectedProductFilterValues($request, $clave);

         if (!empty($valores)) {
            $parametros[$clave] = $valores;
         }
      }

      $busqueda = trim((string) $request->input('buscar', ''));

      if (mb_strlen($busqueda) >= 2) {
         $parametros['buscar'] = $busqueda;
      }

      return $parametros ? preg_replace('/%5B\d+%5D/', '%5B%5D', http_build_query($parametros)) : '';
   }

   private function marcarTarjetasDeListado($nodos, string $consulta = '')
   {
      $folders = $nodos->pluck('product_folder')->filter()->unique()->values();

      if ($folders->isEmpty()) {
         return $nodos;
      }

      $conSubniveles = Product::where('is_active', true)
         ->whereNull('codigo_agrupa')
         ->where('is_abuelo', true)
         ->whereIn('abuelo_folder', $folders)
         ->distinct()
         ->pluck('abuelo_folder')
         ->flip();

      return $nodos->each(function ($nodo) use ($conSubniveles, $consulta) {
         if ($nodo->product_folder && $conSubniveles->has($nodo->product_folder)) {
            $nodo->url_tarjeta = url('/productos/' . $nodo->id) . ($consulta !== '' ? '?' . $consulta : '');
         }
      });
   }

   private function primerArticuloId(Product $nodo, array $visitados = []): int
   {
      $folder = $nodo->product_folder;

      if (!$folder || isset($visitados[$folder])) {
         return $nodo->id;
      }

      $visitados[$folder] = true;

      $articulo = Product::where('is_active', true)
         ->variantes()
         ->where('product_folder', $folder)
         ->orderBy('name')
         ->first();

      if ($articulo) {
         return $articulo->id;
      }

      $siguiente = Product::where('is_active', true)
         ->padres()
         ->where('abuelo_folder', $folder)
         ->orderBy('name')
         ->first();

      return $siguiente ? $this->primerArticuloId($siguiente, $visitados) : $nodo->id;
   }

   private function idsPadresPorTexto(string $texto)
   {
      $like = '%'.$texto.'%';

      $foldersPorHijos = Product::where('is_active', true)
         ->variantes()
         ->whereNotNull('product_folder')
         ->where(fn ($q) => $q->where('name', 'like', $like)
            ->orWhere('code', 'like', $like)
            ->orWhere('category', 'like', $like))
         ->distinct()
         ->pluck('product_folder');

      return Product::where('is_active', true)
         ->padres()
         ->where(function ($q) use ($like, $foldersPorHijos) {
            $q->where('name', 'like', $like)
               ->orWhere('key', 'like', $like)
               ->orWhere('custom_title', 'like', $like)
               ->orWhere('category', 'like', $like)
               ->orWhere('family_name', 'like', $like);

            if ($foldersPorHijos->isNotEmpty()) {
               $q->orWhereIn('product_folder', $foldersPorHijos);
            }
         })
         ->pluck('id');
   }

   private function agruparPadresPorAbuelo($padres)
   {
      if ($padres->whereNotNull('abuelo_folder')->isEmpty()) {
         return $padres->values();
      }

      $contenedores = Product::where('is_active', true)
         ->padres()
         ->get(['id', 'product_folder', 'abuelo_folder'])
         ->keyBy('product_folder');

      $raizPorPadre = [];

      foreach ($padres as $padre) {
         $raizPorPadre[$padre->id] = $this->folderRaiz($padre->product_folder, $contenedores);
      }

      $foldersRaiz = collect($raizPorPadre)->filter()->unique()->values();

      $raices = $foldersRaiz->isEmpty()
         ? collect()
         : Product::where('is_active', true)
            ->raices()
            ->whereIn('product_folder', $foldersRaiz)
            ->with(['images', 'galleryImages'])
            ->get()
            ->keyBy('product_folder');

      $folders = $padres->pluck('product_folder')->filter()->unique()->values();

      $hijosPorFolder = $folders->isEmpty()
         ? collect()
         : Product::where('is_active', true)
            ->variantes()
            ->whereIn('product_folder', $folders)
            ->orderBy('name', 'asc')
            ->get()
            ->groupBy('product_folder');

      $resultado = collect();
      $agregados = [];

      foreach ($padres as $padre) {
         $raizFolder = $raizPorPadre[$padre->id] ?? null;

         $raiz = ($raizFolder && $raizFolder !== $padre->product_folder)
            ? ($raices[$raizFolder] ?? null)
            : null;

         if ($raiz && !isset($raiz->first_child_id)) {
            $primerHijo = $padre->product_folder
               ? ($hijosPorFolder[$padre->product_folder] ?? collect())->first()
               : null;
            $raiz->first_child_id = $primerHijo?->id ?? $padre->id;
         }

         if (!$raiz && $padre->tieneAbuelo()) {
            continue;
         }

         $item = $raiz ?? $padre;

         if (isset($agregados[$item->id])) {
            continue;
         }

         $agregados[$item->id] = true;
         $resultado->push($item);
      }

      return $resultado->each(function ($item) {
         if ($item->esAbuelo() && !isset($item->first_child_id)) {
            $item->first_child_id = $item->getPrimerNieto()?->id ?? $item->id;
         }
      })->values();
   }

   private function getMatchingParentIds(Request $request, array $ignoredKeys = [])
   {
      $directParentsQuery = Product::where('is_active', true)->padres();
      $this->applyProductFilters($directParentsQuery, $request, $ignoredKeys);
      $directParentIds = $directParentsQuery->pluck('id');

      $childrenQuery = Product::where('is_active', true)->variantes();
      $this->applyProductFilters($childrenQuery, $request, $ignoredKeys);
      $matchingFolders = $childrenQuery->whereNotNull('product_folder')->pluck('product_folder')->filter()->unique()->values();

      $parentViaChildrenIds = $matchingFolders->isNotEmpty()
         ? Product::where('is_active', true)->padres()->whereIn('product_folder', $matchingFolders)->pluck('id')
         : collect();

      $parentIds = $directParentIds->merge($parentViaChildrenIds)->unique()->values();
      $selectedFamilies = in_array('familias', $ignoredKeys, true)
         ? []
         : $this->selectedProductFilterValues($request, 'familias');

      if (empty($selectedFamilies) || $parentIds->isEmpty()) {
         return $parentIds;
      }

      $parentsQuery = Product::where('is_active', true)->padres()->whereIn('id', $parentIds);
      $this->applyProductFamilyFilter($parentsQuery, $selectedFamilies);

      return $parentsQuery->pluck('id')->values();
   }

   private function applyProductFamilyFilter($query, array $selectedFamilies): void
   {
      $query->where(function ($inner) use ($selectedFamilies) {
         $inner->whereIn('family_name', $selectedFamilies)
            ->orWhere(function ($pathQuery) use ($selectedFamilies) {
               $pathQuery->where(function ($emptyFamily) {
                  $emptyFamily->whereNull('family_name')
                     ->orWhere('family_name', '');
               })->where(function ($pathFamilies) use ($selectedFamilies) {
                  foreach ($selectedFamilies as $family) {
                     $pathFamilies->orWhereRaw(
                        "SUBSTRING_INDEX(SUBSTRING_INDEX(JSON_UNQUOTE(JSON_EXTRACT(pimcore_data, '$.fullpath')), '/', 4), '/', -1) = ?",
                        [$family]
                     );
                  }
               });
            });
      });
   }

   private function getDynamicProductFilters(Request $request): array
   {
      if (!$this->hasActiveProductFilters($request)) {
         return $this->getFilters();
      }

      $requestKeyMap = [
         'uso' => 'uso',
         'aplicaciones' => 'aplicaciones',
         'temperaturas' => 'temperatura_color',
         'potencias' => 'potencias',
         'ip' => 'ip',
         'familias' => 'familias',
         'voltaje' => 'voltaje',
         'ik' => 'ik',
      ];

      $dynamicFilters = $this->emptyProductFilters();

      foreach ($requestKeyMap as $filterKey => $requestKey) {
         $query = Product::where('is_active', true);
         $this->applyProductFilters($query, $request, [$requestKey]);
         $availableForFacet = $this->buildProductFilters($query->get());
         $dynamicFilters[$filterKey] = $availableForFacet[$filterKey] ?? [];
      }

      return $this->mergeSelectedFiltersIntoAvailable($dynamicFilters, $request);
   }

   private function mergeSelectedFiltersIntoAvailable(array $filters, Request $request): array
   {
      $selectedMap = [
         'uso' => 'uso',
         'aplicaciones' => 'aplicaciones',
         'temperaturas' => 'temperatura_color',
         'potencias' => 'potencias',
         'ip' => 'ip',
         'familias' => 'familias',
         'voltaje' => 'voltaje',
         'ik' => 'ik',
      ];

      foreach ($selectedMap as $filterKey => $requestKey) {
         foreach ($this->selectedProductFilterValues($request, $requestKey) as $selectedValue) {
            if (!in_array($selectedValue, $filters[$filterKey] ?? [], true)) {
               $filters[$filterKey][] = $selectedValue;
            }
         }
      }

      return $this->sortProductFilters($filters);
   }

   private function mapPowerToFilterBucket($power): ?string
   {
      if (!is_numeric($power)) {
         return null;
      }

      $powerValue = (float) $power;

      if ($powerValue < 4) {
         return 'inferior_4w';
      }

      if ($powerValue >= 5 && $powerValue <= 10) {
         return '5_10w';
      }

      if ($powerValue >= 11 && $powerValue <= 18) {
         return '11_18w';
      }

      if ($powerValue > 19) {
         return 'superior_19w';
      }

      return null;
   }

   private function sortProductFilters(array $filters): array
   {
      $filters['uso'] = array_values(array_unique($filters['uso'] ?? []));
      sort($filters['uso']);

      $filters['aplicaciones'] = array_values(array_unique($filters['aplicaciones'] ?? []));
      sort($filters['aplicaciones']);

      $filters['temperaturas'] = array_values(array_unique($filters['temperaturas'] ?? []));
      sort($filters['temperaturas']);

      $filters['ip'] = array_values(array_unique($filters['ip'] ?? []));
      sort($filters['ip']);

      $filters['familias'] = array_values(array_unique($filters['familias'] ?? []));
      sort($filters['familias']);

      $filters['voltaje'] = array_values(array_unique($filters['voltaje'] ?? []));
      sort($filters['voltaje']);

      $filters['ik'] = array_values(array_unique($filters['ik'] ?? []));
      sort($filters['ik']);

      $availablePowerKeys = array_keys($this->powerFilterOptions());
      $filters['potencias'] = array_values(array_intersect(
         $availablePowerKeys,
         array_values(array_unique($filters['potencias'] ?? []))
      ));

      return $filters;
   }

   private function getFilters()
   {
      $cacheKey = 'product_filters_v3';

      $filters = Cache::remember($cacheKey, 3600, function() {
         return $this->buildProductFilters();
      });

      $filters['uso'] = $filters['uso'] ?? [];
      $filters['aplicaciones'] = $filters['aplicaciones'] ?? [];
      $filters['temperaturas'] = $filters['temperaturas'] ?? [];
      $filters['potencias'] = $filters['potencias'] ?? array_keys($this->powerFilterOptions());
      $filters['ip'] = $filters['ip'] ?? [];
      $filters['familias'] = $filters['familias'] ?? [];
      $filters['voltaje'] = $filters['voltaje'] ?? [];
      $filters['ik'] = $filters['ik'] ?? [];

      if (empty($filters['familias'])) {
         $filters = $this->buildProductFilters();
         Cache::put($cacheKey, $filters, 3600);
      }

      return $filters;
   }

   private function buildProductFilters($products = null): array
   {
      $filters = $this->emptyProductFilters();

      $products = $products ?? Product::where('is_active', true)->get();

      foreach ($products as $product) {
         $data = $product->pimcore_data ?? [];

         if (isset($data['use'])) {
            $uso = trim($data['use']);
            if (stripos($uso, 'Interno') !== false) {
               $uso = null;
            }
            if ($uso) {
               $uso = ucfirst($uso);
               if (!in_array($uso, $filters['uso'])) {
                  $filters['uso'][] = $uso;
               }
            }
         }

         if ($product->category && !in_array($product->category, $filters['aplicaciones'])) {
            $filters['aplicaciones'][] = $product->category;
         }

         if (isset($data['colorK']) && !in_array($data['colorK'], $filters['temperaturas'])) {
            $filters['temperaturas'][] = $data['colorK'];
         }

         $powerBucket = $this->mapPowerToFilterBucket($data['power'] ?? null);
         if ($powerBucket && !in_array($powerBucket, $filters['potencias'], true)) {
            $filters['potencias'][] = $powerBucket;
         }

         if (isset($data['ipValue']) && !in_array($data['ipValue'], $filters['ip'])) {
            $filters['ip'][] = $data['ipValue'];
         }

         if (isset($data['voltage']) && $data['voltage'] !== '' && !in_array($data['voltage'], $filters['voltaje'])) {
            $filters['voltaje'][] = $data['voltage'];
         }

         if (isset($data['ikValue']) && $data['ikValue'] !== '' && !in_array($data['ikValue'], $filters['ik'])) {
            $filters['ik'][] = $data['ikValue'];
         }

         $familyName = $product->getFamilyName();
         if ($familyName && !in_array($familyName, $filters['familias'])) {
            $filters['familias'][] = $familyName;
         }
      }

      return $this->sortProductFilters($filters);
   }

   // public function producto($id = null)
   // {
   //     $product = Product::with(['images', 'galleryImages'])
   //         ->where('id', $id)
   //         ->where('is_active', true)
   //         ->firstOrFail();
       
   //     $category = $product->productCategory;
       
   //     $categoryProducts = Product::where('template', $product->template ?? 1)
   //         ->where('is_active', true)
   //         ->where('id', '!=', $product->id)
   //         ->with('images')
   //         ->orderBy('name', 'asc')
   //         ->limit(12)
   //         ->get();
   // $inspirations = $product->spaces()
   // ->with('inspiration')
   // ->get()
   // ->pluck('inspiration')
   // ->filter()
   // ->unique('id');
       
   //     return view('producto', compact('product', 'category', 'categoryProducts', 'inspirations'));
   // }
public function getProductData($id)
{
    $product = Product::with(['images', 'galleryImages'])
        ->where('id', $id)
        ->where('is_active', true)
        ->firstOrFail();
    
    $data = $product->pimcore_data ?? [];
    $surface = $data['surface'] ?? null;
    $surfaceValue = 'Techo';
    if (is_array($surface)) {
        $firstSurface = $surface[0] ?? null;
        if (is_array($firstSurface)) {
            $surfaceValue = ($firstSurface['surface'] ?? '') ?: ($firstSurface['aplicationType'] ?? '') ?: (ucfirst((string) ($firstSurface['name'] ?? '')) ?: 'Techo');
        } elseif (is_string($firstSurface) && trim($firstSurface) !== '') {
            $surfaceValue = $firstSurface;
        }
    } elseif (is_string($surface) && trim($surface) !== '') {
        $surfaceValue = $surface;
    }

    $familyName = $product->family_name;
    $familyPadres = $familyName
        ? Product::where('is_active', true)->whereNull('codigo_agrupa')->where('family_name', $familyName)->get()
        : collect();

    $addWatt = fn($v) => preg_match('/^\d+(\.\d+)?$/', trim((string) $v)) ? trim($v) . 'W' : trim((string) $v);

    $potenciaStr = $familyPadres
        ->map(fn($p) => $p->pimcore_data['power'] ?? null)
        ->filter(fn($v) => !is_null($v) && $v !== '')
        ->unique()
        ->sortBy(fn($v) => (float) preg_replace('/[^0-9.]/', '', $v))
        ->map($addWatt)
        ->values()
        ->implode(' / ') ?: null;

    $tempColorStr = $familyPadres
        ->map(fn($p) => $p->pimcore_data['colorK'] ?? null)
        ->filter(fn($v) => !is_null($v) && $v !== '')
        ->unique()
        ->sortBy(fn($v) => (float) preg_replace('/[^0-9.]/', '', $v))
        ->values()
        ->implode(' / ') ?: null;

    $dimStr = $familyPadres
        ->map(fn($p) => $p->dim_value)
        ->filter(fn($v) => !is_null($v) && $v !== '' && strtoupper((string) $v) !== 'N/A')
        ->unique()
        ->sort()
        ->values()
        ->implode(' / ') ?: null;

    $tecnicaRaw = [
        'POTENCIA' => $potenciaStr,
        'TEMPERATURA DE COLOR' => $tempColorStr,
        "DIMERIZACI\xC3\x93N" => $dimStr,
        'CRI' => $data['criValue'] ?? null,
        'IP' => $data['ipValue'] ?? null,
        'IK' => $data['ikValue'] ?? null,
        'CLASE' => $data['classValue'] ?? null,
        "TENSI\xC3\x93N" => $data['voltage'] ?? null,
        'UGR' => $data['ugrValue'] ?? null,
        'SDCM' => $data['sdcmValue'] ?? null,
        'R9' => $data['r9Value'] ?? null,
        'LED' => $data['Tech'] ?? null,
    ];
    $tecnica = array_filter($tecnicaRaw, fn($v) => !is_null($v) && $v !== '');

    $hasSurface = !empty($data['surface']);
    $generalRaw = [
        'USO' => $data['use'] ?? null,
        'SUPERFICIE' => $hasSurface ? $surfaceValue : null,
        "ILUMINACI\xC3\x93N" => $data['typeOfLight'] ?? null,
        'MEDIDAS' => $data['dimensions'] ?? null,
        'CUT OUT' => $data['cutOut'] ?? null,
        'PESO (KG)' => $data['weight'] ?? null,
        "REGULACI\xC3\x93N" => $data['control'] ?? null,
        'COLOR' => $data['color'] ?? null,
    ];
    $general = array_filter($generalRaw, fn($v) => !is_null($v) && $v !== '');

    return response()->json([
        'id' => $product->id,
        'name' => $product->name,
        'image' => $product->display_image ?? asset('img/placeholder.png'),
        'tecnica' => $tecnica,
        'general' => $general,
    ]);
}
private function getColorVariants($product)
{
    $preferredVariantId = $product->id ?? null;

    if ($product->isPadre()) {
        $childQuery = Product::where('is_active', true)
            ->whereNotNull('codigo_agrupa');

        if ($product->product_folder) {
            $childQuery->where('product_folder', $product->product_folder);
        } elseif ($product->family_name) {
            $childQuery->where('family_name', $product->family_name);
        } else {
            return collect();
        }

        $product = $childQuery->orderBy('name')->first();
        if (!$product) {
            return collect();
        }
    }

    $data = $product->pimcore_data ?? [];
    $baseSpecKey = $this->buildSpecKey($data);

    $folder = $product->product_folder;
    if ($folder) {
        $query = Product::where('is_active', true)
            ->where('product_folder', $folder)
            ->whereNotNull('codigo_agrupa');
    } else {
        $family = $product->family_name;
        if (!$family) return collect();
        $query = Product::where('is_active', true)
            ->where('family_name', $family)
            ->whereNotNull('codigo_agrupa');
    }

    $variants = $query->get()
        ->filter(function($p) use ($baseSpecKey) {
            $pData = $p->pimcore_data;
            return $this->buildSpecKey($pData ?? []) === $baseSpecKey;
        })
        ->values();

    $variants = $this->deduplicateColorVariants($variants, $preferredVariantId);

    $colorOrder = \App\Models\ColorConfig::getOrderedNames();
    $variants = $variants->sortBy(function ($v) use ($colorOrder) {
        $color = $v->pimcore_data['color'] ?? '';
        $idx = array_search($color, $colorOrder);
        return $idx === false ? 9999 : $idx;
    })->values();

    return $variants->count() >= 1 ? $variants : collect();
}

private function deduplicateColorVariants($variants, $preferredVariantId = null)
{
    return $variants
        ->groupBy(function ($variant) {
            $color = trim((string) data_get($variant, 'pimcore_data.color', ''));
            return $color !== '' ? mb_strtolower($color) : 'variant-' . $variant->id;
        })
        ->map(function ($group) use ($preferredVariantId) {
            if ($preferredVariantId) {
                $preferred = $group->firstWhere('id', $preferredVariantId);
                if ($preferred) {
                    return $preferred;
                }
            }

            return $group->sortBy('id')->first();
        })
        ->values();
}

private function buildSpecKey(array $data): string
{
    $normalize = function ($value) {
        if (is_string($value)) {
            return strtolower(trim($value));
        }
        return (string)($value ?? '');
    };

    return implode('|', [
        $normalize($data['power'] ?? ''),
        $normalize($data['dimensions'] ?? ''),
        $normalize($data['angle'] ?? ''),
        $normalize($data['colorK'] ?? ''),
        $normalize($data['driverModel'] ?? ''),
        $normalize($data['driverType'] ?? ''),
    ]);
}
private function getMorfologia($dimensions)
{
    if (empty($dimensions)) return 'N/A';
    
    if (strpos($dimensions, "\xC3\x98") !== false) {
        return 'Redondo';
    }

    preg_match_all('/\d+/', $dimensions, $matches);
    if (count($matches[0]) >= 2) {
        $num1 = (int)$matches[0][0];
        $num2 = (int)$matches[0][1];
        
        $diff = abs($num1 - $num2);
        if ($diff <= ($num1 * 0.1)) {
            return 'Cuadrado';
        }
        
        return 'Rectangular';
    }
    
    return 'N/A';
}
public function getComparadorProducts(Request $request)
{
    $morfologia = $request->get('morfologia');
    
    $query = Product::where('is_active', true)
        ->where('product_category_id', 5)
        ->with('images');
    
    if ($morfologia && $morfologia !== 'N/A') {
        $query->get()->filter(function($p) use ($morfologia) {
            $dims = $p->pimcore_data['dimensions'] ?? '';
            return $this->getMorfologia($dims) === $morfologia;
        });
    }
    
    $products = $query->get()->map(function($product) {
        $product->morfologia = $this->getMorfologia($product->pimcore_data['dimensions'] ?? '');
        return $product;
    });
    
    return response()->json($products);
}

public function getComparadorInspirations(Request $request)
{
    $productIds = $request->input('product_ids', []);
    if (empty($productIds)) {
        return response()->json(['inspirations' => []]);
    }

    $parentIds = [];
    foreach ($productIds as $pid) {
        $product = Product::find($pid);
        if (!$product) continue;

        if ($product->esVariante()) {
            $folder = $product->product_folder;
            if ($folder) {
                $parent = Product::where('is_active', true)
                    ->padres()
                    ->where('product_folder', $folder)
                    ->first();
                if ($parent) {
                    $parentIds[] = $parent->id;
                    continue;
                }
            }
        }
        $parentIds[] = $product->id;
    }

    $parentIds = array_unique($parentIds);

    $inspirations = collect();
    foreach ($parentIds as $pid) {
        $prod = Product::find($pid);
        if (!$prod) continue;
        $prodInspirations = $prod->spaces()
            ->with('inspiration')
            ->get()
            ->pluck('inspiration')
            ->filter()
            ->unique('id');
        $inspirations = $inspirations->merge($prodInspirations);
    }

    $inspirations = $inspirations->unique('id')->values();

    return response()->json([
        'inspirations' => $inspirations->map(function($insp) {
            return [
                'id' => $insp->id,
                'title' => $insp->title,
                'image' => $insp->image,
            ];
        })
    ]);
}

public function getProductColorVariantsForComparador($id)
{
    $product = Product::findOrFail($id);
    $colorVariants = $this->getColorVariants($product);

    return response()->json([
        'variants' => $colorVariants->map(function($v) {
            return [
                'id' => $v->id,
                'color' => $v->pimcore_data['color'] ?? 'N/A',
                'image' => $v->pimcore_image_url,
                'color_image' => $v->color_image ? asset($v->color_image) : null,
                'data' => $v->pimcore_data
            ];
        })
    ]);
}

private function getColorHex($colorName)
{
    return \App\Models\ColorConfig::getHex($colorName);
}
public function producto($id = null)
{
    $product = Product::with(['images', 'galleryImages', 'productCategory'])
        ->where('id', $id)
        ->where('is_active', true)
        ->firstOrFail();

    if ($product->isPadre() && $this->esNodoDeListado($product)) {
        return redirect(url('/productos/' . $product->id));
    }

    if ($product->esAbuelo()) {
        $primerNieto = $product->getPrimerNieto();

        if ($primerNieto) {
            return redirect(url('/producto/' . $primerNieto->id));
        }
    }

    $category = $product->productCategory;

    if (!$category && $product->family_name) {
        $category = \App\Models\ProductCategory::where('name', $product->family_name)->first();
        if ($category) {
            $product->product_category_id = $category->id;
            $product->saveQuietly();
        }
    }

    if ($category && $category->template) {
        $product->template = $category->template;
    }

    $colorVariants = $this->getColorVariants($product);
    $hasColorVariants = $colorVariants->count() > 1;

    $familySiblings = collect();
    if ($product->codigo_agrupa) {
        $siblingQuery = Product::where('codigo_agrupa', $product->codigo_agrupa)
            ->where('is_active', true)
            ->orderBy('name');
        if ($product->product_folder) {
            $siblingQuery->where('product_folder', $product->product_folder);
        }
        $familySiblings = $siblingQuery->get();
    } elseif ($product->product_folder) {
        $familySiblings = Product::whereNotNull('codigo_agrupa')
            ->where('product_folder', $product->product_folder)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
    }

    $currentFamily = $product->getFamilyName();

    $matchCategory = $product->category;
    if (empty($matchCategory) && $product->product_folder) {
        $matchCategory = Product::where('product_folder', $product->product_folder)
            ->whereNotNull('codigo_agrupa')
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->value('category');
    }
    if (empty($matchCategory) && $currentFamily) {
        $matchCategory = Product::where('family_name', $currentFamily)
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->value('category');
    }

    $categoryProducts = collect();
    if (!empty($matchCategory)) {
        $foldersWithCategory = Product::whereNotNull('codigo_agrupa')
            ->where('category', $matchCategory)
            ->whereNotNull('product_folder')
            ->distinct()
            ->pluck('product_folder');

        $excludeFolder = $product->product_folder;
        $excludeAbuelo = $product->abuelo_folder;

        $categoryPadres = Product::where('is_active', true)
            ->padres()
            ->whereIn('product_folder', $foldersWithCategory)
            ->when($excludeFolder, fn($q) => $q->where('product_folder', '!=', $excludeFolder))
            ->when($excludeAbuelo, fn($q) => $q->where(function ($inner) use ($excludeAbuelo) {
                $inner->whereNull('abuelo_folder')->orWhere('abuelo_folder', '!=', $excludeAbuelo);
            }))
            ->with('images')
            ->orderBy('name', 'asc')
            ->get();

        $categoryProducts = $this->agruparPadresPorAbuelo($categoryPadres)
            ->groupBy('family_name')
            ->map(fn($group) => $group->first())
            ->values()
            ->take(20);
    }

    $parentProduct = null;
    if ($product->esVariante()) {
        if ($product->product_folder) {
            $parentProduct = Product::where('is_active', true)
                ->padres()
                ->where('product_folder', $product->product_folder)
                ->first();
        } elseif ($currentFamily) {
            $parentProduct = Product::where('is_active', true)
                ->padres()
                ->where('family_name', $currentFamily)
                ->first();
        }
    }

    $sourceProduct = $parentProduct ?? $product;

    $currentPadre = $product->isPadre() ? $product : ($parentProduct ?? null);
    $abueloFolder = $currentPadre?->abuelo_folder ?? $product->abuelo_folder;
    $carouselVariants = collect();

    if (!empty($abueloFolder)) {
        $carouselVariants = Product::where('is_active', true)
            ->padres()
            ->where('abuelo_folder', $abueloFolder)
            ->with('images')
            ->orderBy('name', 'asc')
            ->get();
    } elseif (!empty($currentFamily)) {
        $carouselVariants = Product::where('is_active', true)
            ->padres()
            ->whereNull('abuelo_folder')
            ->where('is_abuelo', false)
            ->where('family_name', $currentFamily)
            ->with('images')
            ->orderBy('name', 'asc')
            ->get();
    }

    if ($currentPadre) {
        $carouselVariants = $carouselVariants
            ->reject(fn($p) => $p->id === $currentPadre->id)
            ->prepend($currentPadre)
            ->values();
    } else {
        $carouselVariants = $carouselVariants->values();
    }
    $comparalosProducts = $carouselVariants
        ->map(function ($p) {
            $p->morfologia = $this->getMorfologia($p->pimcore_data['dimensions'] ?? '');
            return $p;
        })
        ->values();
    $comparalosMorfologias = $comparalosProducts
        ->pluck('morfologia')
        ->filter(fn($m) => !empty($m) && $m !== 'N/A')
        ->unique()
        ->sort()
        ->values();

    $inspirations = $sourceProduct->spaces()
        ->with('inspiration')
        ->get()
        ->pluck('inspiration')
        ->filter()
        ->unique('id');

    $proyectosRelacionados = $category
        ? Content::where('section_id', 90)
            ->whereNotNull('img1')
            ->whereHas('productCategories', fn($q) => $q->where('product_categories.id', $category->id))
            ->get()
            ->sortBy(fn($proyecto) => is_null($proyecto->order) || $proyecto->order === '' ? 'zzzzz' : strtoupper($proyecto->order))
            ->values()
        : collect();
    
    $section1 = Content::where('section_id', 32)->first() ?? new Content();
    $section2 = Content::where('section_id', 33)->first() ?? new Content();
    $locales = Local::all();
    
    $products = Product::where('is_active', true)->with('images')->get();
    
    $filterOptions = [
        'uso' => [],
        'aplicaciones' => [],
        'power' => [],
        'ip' => [],
        'colorK' => [],
        'morfologia' => [],
    ];

    foreach ($products as $prod) {
        $data = $prod->pimcore_data;
        if (isset($data['use']) && !in_array($data['use'], $filterOptions['uso'])) {
            $filterOptions['uso'][] = $data['use'];
        }
        if ($prod->category && !in_array($prod->category, $filterOptions['aplicaciones'])) {
            $filterOptions['aplicaciones'][] = $prod->category;
        }
        if (isset($data['power']) && !in_array($data['power'], $filterOptions['power'])) {
            $filterOptions['power'][] = $data['power'];
        }
        if (isset($data['ipValue']) && !in_array($data['ipValue'], $filterOptions['ip'])) {
            $filterOptions['ip'][] = $data['ipValue'];
        }
        if (isset($data['colorK']) && !in_array($data['colorK'], $filterOptions['colorK'])) {
            $filterOptions['colorK'][] = $data['colorK'];
        }
        if (isset($data['productType']) && !in_array($data['productType'], $filterOptions['morfologia'])) {
            $filterOptions['morfologia'][] = $data['productType'];
        }
    }

    foreach ($filterOptions as $key => $values) {
        if ($key === 'power' || $key === 'colorK') {
            sort($filterOptions[$key], SORT_NUMERIC);
        } else {
            sort($filterOptions[$key]);
        }
    }

    $morfologias = $categoryProducts->map(function($p) {
        return $this->getMorfologia($p->pimcore_data['dimensions'] ?? '');
    })->unique()->filter(fn($m) => $m !== 'N/A')->sort()->values();
    
    return view('producto', compact(
        'product',
        'category',
        'categoryProducts',
        'familySiblings',
        'carouselVariants',
        'comparalosProducts',
        'comparalosMorfologias',
        'inspirations',
        'proyectosRelacionados',
        'section1',
        'section2',
        'locales',
        'filterOptions',
        'products',
        'colorVariants',
        'hasColorVariants',
        'morfologias',
        'sourceProduct'
    ));
}

public function getHijosDePadre($id)
{
    $padre = Product::where('id', $id)
        ->where('is_active', true)
        ->firstOrFail();

    $children = collect();
    if ($padre->product_folder) {
        $children = Product::where('is_active', true)
            ->whereNotNull('codigo_agrupa')
            ->where('product_folder', $padre->product_folder)
            ->orderBy('name')
            ->get();
    }

    $catalogDownloadUrl = $padre->catalog_url
        ? route('producto.descargar', [$padre->id, 'catalogo'])
        : null;

    return response()->json([
        'catalog_download_url' => $catalogDownloadUrl,
        'children' => $children->map(function ($child) {
            $data = $child->pimcore_data ?? [];
            return [
                'id' => $child->id,
                'name' => $child->name,
                'code' => $child->code,
                'color' => $data['color'] ?? null,
                'tech' => $data['Tech'] ?? $data['typeOfLight'] ?? null,
                'flux' => isset($data['flux']) ? number_format((float)$data['flux']) : null,
                'power' => $data['power'] ?? null,
                'colorK' => $data['colorK'] ?? null,
                'criValue' => $data['criValue'] ?? null,
                'angle' => $data['angle'] ?? null,
                'lmW' => $data['lmW'] ?? null,
                'driver_format' => $child->driver_format,
                'dim_value' => $child->dim_value,
                'dimensions' => $data['dimensions'] ?? null,
                'ipValue' => $data['ipValue'] ?? null,
                'ficha_download_url' => route('producto.descargar', [$child->id, 'ficha-tecnica']),
                'cad_url' => $child->getDescargasPimcore()['cad'],
                'ies_url' => $child->getDescargasPimcore()['ies'],
                'two_d_url' => $child->getDescargasPimcore()['two_d'],
                'instructions_url' => $child->getDescargasPimcore()['instrucciones'],
                'sticker_url' => $child->getDescargasPimcore()['catalogo'],
            ];
        })->values(),
    ]);
}

public function fichaTecnica($id)
{
    $product = Product::with(['images', 'productCategory'])
        ->where('id', $id)
        ->where('is_active', true)
        ->firstOrFail();

    $pimcoreBaseUrl = 'https://pim.ideailuminacion.com.ar';

    $familyName = $product->getFamilyName();

    $parentProduct = $product;
    if ($product->esVariante() && $product->product_folder) {
        $padre = Product::where('is_active', true)
            ->padres()
            ->where('product_folder', $product->product_folder)
            ->first();
        if ($padre) {
            $parentProduct = $padre;
        }
    }

    $parentData = $parentProduct->pimcore_data ?? [];
    $parentFullpath = $parentData['fullpath'] ?? '';

    $parts = explode('/', trim($parentFullpath, '/'));
    $parentName = end($parts) ?: $familyName;

    $children = collect();
    if ($parentProduct->product_folder) {
        $children = Product::where('is_active', true)
            ->whereNotNull('codigo_agrupa')
            ->where('product_folder', $parentProduct->product_folder)
            ->orderBy('name', 'ASC')
            ->get();
    }

    $mainImage = ImagenFicha::preparar($this->getFichaTecnicaMainImage($product, $parentProduct), 320, 240);

    $fuentesDeDatos = collect([$parentProduct])
        ->when($product->id !== $parentProduct->id, fn ($fuentes) => $fuentes->push($product))
        ->merge($children)
        ->map(fn ($fuente) => $fuente->pimcore_data ?? []);

    $tieneDato = fn ($valor) => !is_null($valor) && $valor !== '' && $valor !== [] && strtoupper((string) (is_array($valor) ? 'x' : $valor)) !== 'N/A';

    foreach (['criValue', 'ipValue', 'ikValue', 'classValue', 'voltage', 'ugrValue', 'sdcmValue', 'r9Value', 'Tech', 'use', 'typeOfLight', 'dimensions', 'cutOut', 'weight', 'control', 'color', 'surface', 'twoDImage', 'lightDiagram', 'aditionalLDP', 'texLDP'] as $clave) {
        if ($tieneDato($parentData[$clave] ?? null)) {
            continue;
        }

        $propio = $fuentesDeDatos->skip(1)->first()[$clave] ?? null;

        if ($product->id !== $parentProduct->id && $tieneDato($propio)) {
            $parentData[$clave] = $propio;
            continue;
        }

        $valores = $fuentesDeDatos->pluck($clave)->filter($tieneDato);

        if ($valores->isEmpty()) {
            continue;
        }

        $parentData[$clave] = is_array($valores->first())
            ? $valores->first()
            : $valores->map(fn ($valor) => trim((string) $valor))->unique()->implode(' / ');
    }

    $twoDImageUrl = isset($parentData['twoDImage']['fullpath'])
        ? $pimcoreBaseUrl . $parentData['twoDImage']['fullpath']
        : null;
    $twoDImage = ImagenFicha::preparar($twoDImageUrl, 340, 150);

    $aditionalLDPUrl = isset($parentData['aditionalLDP']['fullpath'])
        ? $pimcoreBaseUrl . $parentData['aditionalLDP']['fullpath']
        : null;

    $lightDiagramUrl = isset($parentData['lightDiagram']['fullpath'])
        ? $pimcoreBaseUrl . $parentData['lightDiagram']['fullpath']
        : null;

    $surfaceIconUrl = null;
    $surfaceName = '';
    if (isset($parentData['surface']) && is_array($parentData['surface'])) {
        $firstSurface = $parentData['surface'][0] ?? null;
        if ($firstSurface) {
            if (isset($firstSurface['iconImageIdea']['fullpath'])) {
                $surfaceIconUrl = $pimcoreBaseUrl . $firstSurface['iconImageIdea']['fullpath'];
            }
            $surfaceName = ($firstSurface['surface'] ?? '') ?: ($firstSurface['aplicationType'] ?? '') ?: ucfirst((string) ($firstSurface['name'] ?? ''));
        }
    }

    $tecnica = [
        'CRI' => $parentData['criValue'] ?? '',
        "INDICE DE PROTECCI\xC3\x93N" => $parentData['ipValue'] ?? '',
        "RESISTENCIA AL IMPACTO MEC\xC3\x81NICO" => $parentData['ikValue'] ?? '',
        'CLASE' => $parentData['classValue'] ?? '',
        "TENSI\xC3\x93N" => $parentData['voltage'] ?? '',
        'UGR' => $parentData['ugrValue'] ?? '',
        'SDCM' => $parentData['sdcmValue'] ?? '',
        'R9' => $parentData['r9Value'] ?? '',
    ];

$general = [
        'USO' => $parentData['use'] ?? '',
        'SUPERFICIE' => $surfaceName ?: '',
        "ILUMINACI\xC3\x93N" => $parentData['typeOfLight'] ?? '',
        'MEDIDAS' => $parentData['dimensions'] ?? '',
        'CUT OUT' => $parentData['cutOut'] ?? '',
        'PESO (KG)' => $parentData['weight'] ?? '',
        "REGULACI\xC3\x93N" => $parentData['control'] ?? '',
        'COLOR' => $parentData['color'] ?? '',
    ];

    $description = $parentData['texLDP'] ?? '';

    $surfaceIcon = ImagenFicha::preparar($surfaceIconUrl, 30, 30);
    $lightDiagram = ImagenFicha::preparar($lightDiagramUrl, 30, 30);
    $logo = ImagenFicha::logoNegro(public_path('img/3a7a700cd6b2f213a810aa0b5405f76119e8049f.png'), 96, 14);

    $titulo = mb_strtoupper((string) ($familyName ?: $parentName));
    $subtitulo = mb_strtoupper((string) $parentName);

    if ($titulo !== '' && str_starts_with($subtitulo, $titulo . ' ')) {
        $subtitulo = trim(mb_substr($subtitulo, mb_strlen($titulo)));
    } elseif ($subtitulo === $titulo) {
        $subtitulo = '';
    }

    $tech = strtoupper((string) ($parentData['Tech'] ?? ''));
    preg_match('/\b(COB|SMD|DOB)\b/', $tech, $tipoLed);
    $ip = trim(explode('/', (string) ($parentData['ipValue'] ?? ''))[0]);

    $iconos = collect([
        $ip !== '' ? ['texto' => 'IP' . $ip] : null,
        $tech !== '' ? ['texto' => $tipoLed[1] ?? $tech] : null,
        $lightDiagram ? ['imagen' => $lightDiagram] : null,
        $surfaceIcon ? ['imagen' => $surfaceIcon] : null,
    ])->filter()->values();

    $primeraImagen = fn ($galeria) => collect($galeria ?? [])->pluck('image.fullpath')->filter()->first();

    $fotometrias = ($children->isNotEmpty() ? $children : collect([$product]))
        ->map(function ($articulo) use ($primeraImagen, $pimcoreBaseUrl) {
            $datos = $articulo->pimcore_data ?? [];
            $lux = $primeraImagen($datos['luxToDistanceGallery'] ?? null);
            $flux = $primeraImagen($datos['fluxGallery'] ?? null);

            return [
                'clave' => $lux . '|' . $flux,
                'kelvin' => trim((string) ($datos['colorK'] ?? '')),
                'lux' => $lux ? $pimcoreBaseUrl . $lux : null,
                'flux' => $flux ? $pimcoreBaseUrl . $flux : null,
            ];
        })
        ->filter(fn ($fila) => $fila['lux'] || $fila['flux'])
        ->groupBy('clave')
        ->map(function ($grupo) {
            $kelvins = $grupo->pluck('kelvin')->filter()->unique()
                ->map(fn ($k) => preg_replace('/\s*K$/i', '', $k) . 'k')
                ->implode(' / ');

            return [
                'kelvin' => $kelvins,
                'lux' => ImagenFicha::preparar($grupo->first()['lux'], 165, 215),
                'flux' => ImagenFicha::preparar($grupo->first()['flux'], 165, 215),
            ];
        })
        ->filter(fn ($bloque) => $bloque['lux'] || $bloque['flux'])
        ->values();

    $accesorios = collect($parentData['accesories'] ?? [])
        ->map(function ($accesorio) use ($pimcoreBaseUrl) {
            $imagen = $accesorio['mainImage']['fullpath'] ?? $accesorio['parent']['mainImage']['fullpath'] ?? null;

            return [
                'codigo' => $accesorio['code'] ?? $accesorio['parent']['code'] ?? '',
                'nombre' => $accesorio['parent']['name'] ?? $accesorio['name'] ?? '',
                'imagen' => $imagen ? ImagenFicha::preparar($pimcoreBaseUrl . $imagen, 200, 170) : null,
            ];
        })
        ->filter(fn ($accesorio) => $accesorio['codigo'] !== '' || $accesorio['nombre'] !== '')
        ->unique(fn ($accesorio) => $accesorio['codigo'].'|'.$accesorio['nombre'])
        ->values();

    $pdf = Pdf::loadView('pdf.ficha-tecnica', compact(
        'product',
        'parentProduct',
        'familyName',
        'parentName',
        'children',
        'mainImage',
        'twoDImage',
        'lightDiagram',
        'surfaceIcon',
        'tecnica',
        'general',
        'description',
        'logo',
        'accesorios',
        'titulo',
        'subtitulo',
        'iconos',
        'fotometrias'
    ));

    $pdf->setPaper('a4', 'portrait');
    $pdf->render();

    $pdf->getDomPDF()->getCanvas()->page_script(function (int $pagina, int $total, $canvas, $metricas) {
        $fuente = $metricas->getFont('Helvetica');
        $texto = "P\xC3\xA1g. {$pagina} / {$total}";
        $ancho = $metricas->getTextWidth($texto, $fuente, 5.25);
        $canvas->text($canvas->get_width() - 34 - $ancho, $canvas->get_height() - 42, $texto, $fuente, 5.25, [0, 0, 0]);
    });

    $nombreArchivo = trim(preg_replace('/\s+/u', ' ', preg_replace('#[\\/:*?"<>|]+#u', ' ', (string) ($parentName ?: $familyName ?: 'producto'))));
    $filename = "Ficha T\xC3\xA9cnica " . $nombreArchivo . '.pdf';

    return $pdf->download($filename);
}

public function apiSearch(Request $request)
{
    $query = trim((string) $request->input('nombre', ''));

    if (mb_strlen($query) < 2) {
        return response()->json([]);
    }

    $matchingFolders = Product::where('is_active', true)
        ->whereNotNull('codigo_agrupa')
        ->whereNotNull('product_folder')
        ->where(function ($q) use ($query) {
            $q->where('category', 'like', "%{$query}%");
        })
        ->pluck('product_folder')
        ->filter()
        ->unique()
        ->values();

    $parents = Product::where('is_active', true)
        ->padres()
        ->where(function ($q) use ($query, $matchingFolders) {
            $q->where('name', 'like', "%{$query}%")
              ->orWhere('code', 'like', "%{$query}%")
              ->orWhere('custom_title', 'like', "%{$query}%")
              ->orWhere('category', 'like', "%{$query}%");

            if ($matchingFolders->isNotEmpty()) {
                $q->orWhereIn('product_folder', $matchingFolders);
            }
        })
        ->with('images')
        ->orderBy('name', 'asc')
        ->take(12)
        ->get();

    $folders = $parents->pluck('product_folder')->filter()->unique()->values()->toArray();

    $firstChildByFolder = collect();
    if (!empty($folders)) {
        $allChildren = Product::whereNotNull('codigo_agrupa')
            ->where('is_active', true)
            ->whereIn('product_folder', $folders)
            ->orderBy('name')
            ->get();

        foreach ($allChildren as $child) {
            $folder = $child->product_folder;
            if ($folder && !$firstChildByFolder->has($folder)) {
                $firstChildByFolder->put($folder, $child->id);
            }
        }
    }

    $products = $parents->map(function ($product) use ($firstChildByFolder) {
        $folder = $product->product_folder;
        $targetId = $folder ? ($firstChildByFolder->get($folder) ?? $product->id) : $product->id;

        return [
            'id' => $targetId,
            'name' => $product->displayTitle,
            'code' => $product->code,
            'image_url' => $product->displayImage,
        ];
    });

    return response()->json($products);
}

private function getFichaTecnicaMainImage(Product $product, Product $parentProduct): ?string
{
    foreach ([$product, $parentProduct] as $candidate) {
        foreach (['color_image', 'custom_image'] as $field) {
            if (!empty($candidate->$field)) {
                $localImage = $this->imagePathToDataUri($candidate->$field);
                if ($localImage) {
                    return $localImage;
                }

                return asset($candidate->$field);
            }
        }

        if (!empty($candidate->pimcore_image_url)) {
            return $candidate->pimcore_image_url;
        }
    }

    return null;
}

private function imagePathToDataUri(?string $path): ?string
{
    if (empty($path) || preg_match('/^https?:\/\//i', $path)) {
        return null;
    }

    $relativePath = ltrim($path, '/\\');
    $absolutePath = public_path($relativePath);
    if (!is_file($absolutePath)) {
        return null;
    }

    $mime = mime_content_type($absolutePath) ?: 'image/png';
    return 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($absolutePath));
}
}
