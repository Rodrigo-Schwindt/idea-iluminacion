<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Support\OcultamientoJerarquico;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $modoOrden = $request->boolean('modo_orden');

        if ($modoOrden) {
            $products = Product::raices()
                ->when($request->search, fn($q, $s) => $q->search($s))
                ->orderByRaw("CASE WHEN sort_order IS NULL OR sort_order = '' THEN 1 ELSE 0 END")
                ->orderByRaw("LENGTH(sort_order)")
                ->orderBy('sort_order')
                ->paginate(50);

            $categories = collect();
            $families = collect();
            $colors = collect();
            $uses = collect();

            if ($request->ajax()) {
                return view('admin.products._results', compact('products', 'modoOrden'));
            }

            return view('admin.products.index', compact('products', 'categories', 'families', 'colors', 'uses', 'modoOrden'));
        }

        $products = Product::query()
            ->when($request->search, fn($q, $s) => $q->search($s))
            ->when($request->category, fn($q, $c) => $q->where('category', $c))
            ->when($request->family, fn($q, $f) => $q->where('product_category_id', $f))
            ->when($request->color, fn($q, $c) => $q->whereRaw(
                "JSON_UNQUOTE(JSON_EXTRACT(pimcore_data, '$.color')) = ?", [$c]
            ))
            ->when($request->use, fn($q, $u) => $q->whereRaw(
                "JSON_UNQUOTE(JSON_EXTRACT(pimcore_data, '$.use')) = ?", [$u]
            ))
            ->when($request->tipo === 'padre', fn($q) => $q->whereNull('codigo_agrupa'))
            ->when($request->tipo === 'variante', fn($q) => $q->whereNotNull('codigo_agrupa'))
            ->when($request->tipo === 'abuelo', fn($q) => $q->where('is_abuelo', true))
            ->latest('last_sync_at')
            ->paginate(25);

        $categories = Product::distinct()
            ->whereNotNull('category')
            ->orderBy('category')
            ->pluck('category');

        $families = ProductCategory::orderBy('name')->get(['id', 'name']);

        $colors = Product::selectRaw("JSON_UNQUOTE(JSON_EXTRACT(pimcore_data, '$.color')) as color")
            ->whereRaw("JSON_EXTRACT(pimcore_data, '$.color') IS NOT NULL")
            ->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(pimcore_data, '$.color')) NOT IN ('null', '', '-', 'N/A')")
            ->distinct()
            ->orderBy('color')
            ->pluck('color')
            ->filter()
            ->values();

        $uses = Product::selectRaw("JSON_UNQUOTE(JSON_EXTRACT(pimcore_data, '$.use')) as use_type")
            ->whereRaw("JSON_EXTRACT(pimcore_data, '$.use') IS NOT NULL")
            ->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(pimcore_data, '$.use')) NOT IN ('null', '', 'Interno')")
            ->distinct()
            ->orderBy('use_type')
            ->pluck('use_type')
            ->filter()
            ->values();

        $modoOrden = false;

        if ($request->ajax()) {
            return view('admin.products._results', compact('products', 'modoOrden'));
        }

        return view('admin.products.index', compact('products', 'categories', 'families', 'colors', 'uses', 'modoOrden'));
    }

    public function sync()
    {
        Artisan::call('pimcore:sync-products');

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Productos sincronizados correctamente con Pimcore');
    }

    public function edit(Product $product)
    {
        $childColorGroups = collect();

        if ($product->isPadre()) {
            $folder = $product->product_folder;
            if ($folder) {
                $children = Product::whereNotNull('codigo_agrupa')
                    ->where('product_folder', $folder)
                    ->orderBy('name')
                    ->get();

                $childColorGroups = $children
                    ->filter(fn($c) => !empty($c->pimcore_data['color']))
                    ->groupBy(fn($c) => $c->pimcore_data['color'])
                    ->map(fn($group, $color) => (object)[
                        'color'         => $color,
                        'slug'          => \Illuminate\Support\Str::slug($color, '_'),
                        'children'      => $group,
                        'current_image' => $group->first(fn($c) => $c->color_image !== null)?->color_image,
                        'count'         => $group->count(),
                    ])
                    ->sortKeys()
                    ->values();
            }
        }

        return view('admin.products.edit', compact('product', 'childColorGroups'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'custom_title'      => 'nullable|string|max:255',
            'custom_description'=> 'nullable|string',
            'custom_image'      => 'nullable|image|max:2048',
            'color_image'       => 'nullable|image|max:2048',
            'is_active'         => 'boolean',
            'disponible'        => 'boolean',
            'remove_image'      => 'nullable|boolean',
            'remove_color_image'=> 'nullable|boolean',
            'sort_order'        => ['nullable', 'string', 'max:10', 'regex:/^[A-Z]*$/'],
        ]);

        if ($request->boolean('remove_image')) {
            $this->deleteFile($product, 'custom_image');
            unset($validated['custom_image']);
        }

        if ($request->boolean('remove_color_image')) {
            $this->deleteFile($product, 'color_image');
            unset($validated['color_image']);
        }

        if ($request->hasFile('custom_image')) {
            $validated['custom_image'] = $this->storeImage($request, $product, 'custom_image', '');
        }

        if ($request->hasFile('color_image')) {
            $validated['color_image'] = $this->storeImage($request, $product, 'color_image', 'color_');
        }

        $validated['is_active'] = $request->boolean('is_active');
        $validated['disponible'] = $request->boolean('disponible');
        if (array_key_exists('sort_order', $validated)) {
            $validated['sort_order'] = $validated['sort_order'] ?: null;
        }

        if ((bool) $product->is_active !== $validated['is_active']) {
            $validated['oculto_por_jerarquia'] = false;
        }

        $product->update($validated);

        $cascada = OcultamientoJerarquico::aplicar();
        $product->refresh();

        if ($product->isPadre()) {
            $folder = $product->product_folder;
            if ($folder) {
                $children = Product::whereNotNull('codigo_agrupa')
                    ->where('product_folder', $folder)
                    ->get();

                $colorMap = $request->input('color_map', []);

                foreach ($request->input('remove_color_images', []) as $slug => $val) {
                    $colorName = $colorMap[$slug] ?? null;
                    if (!$colorName) continue;
                    $children->filter(fn($c) => ($c->pimcore_data['color'] ?? '') === $colorName)
                        ->each(function ($child) {
                            if ($child->color_image && file_exists(public_path($child->color_image))) {
                                unlink(public_path($child->color_image));
                            }
                            $child->update(['color_image' => null]);
                        });
                }

                foreach ($request->file('color_images', []) as $slug => $file) {
                    $colorName = $colorMap[$slug] ?? null;
                    if (!$colorName || !$file->isValid()) continue;
                    $filename = time() . '_color_' . $slug . '_' . $file->getClientOriginalName();
                    $file->move(public_path('img'), $filename);
                    $path = 'img/' . $filename;
                    $children->filter(fn($c) => ($c->pimcore_data['color'] ?? '') === $colorName)
                        ->each(function ($child) use ($path) {
                            if ($child->color_image && file_exists(public_path($child->color_image))) {
                                unlink(public_path($child->color_image));
                            }
                            $child->update(['color_image' => $path]);
                        });
                }
            }
        }

        $backQuery = $request->input('_back_query', '');
        $redirectUrl = route('admin.products.index') . ($backQuery ? '?' . $backQuery : '');

        $mensaje = 'Producto actualizado correctamente.';

        if ($cascada['ocultados'] > 0) {
            $mensaje .= " Se ocultaron {$cascada['ocultados']} productos que dependen de él.";
        }

        if ($cascada['restaurados'] > 0) {
            $mensaje .= " Se volvieron a mostrar {$cascada['restaurados']} productos que dependen de él.";
        }

        if ($product->oculto_por_jerarquia) {
            $ancestro = OcultamientoJerarquico::ancestroOculto($product);
            $mensaje .= ' Sigue oculto porque '.($ancestro?->display_title ?? 'un producto superior').' está inactivo.';
        }

        return redirect($redirectUrl)->with('success', $mensaje);
    }

    public function destroy(Product $product)
    {
        $this->deleteFile($product, 'custom_image');
        $this->deleteFile($product, 'color_image');

        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Producto eliminado correctamente');
    }

    public function updateSortOrder(Request $request, Product $product)
    {
        $request->validate([
            'sort_order' => ['nullable', 'string', 'max:10', 'regex:/^[A-Z]*$/'],
        ]);

        $product->update(['sort_order' => $request->sort_order ?: null]);

        return response()->json(['ok' => true]);
    }

    private function deleteFile(Product $product, string $field): void
    {
        if ($product->$field && file_exists(public_path($product->$field))) {
            unlink(public_path($product->$field));
        }
        $product->$field = null;
    }

    private function storeImage(Request $request, Product $product, string $field, string $prefix): string
    {
        $this->deleteFile($product, $field);
        $file = $request->file($field);
        $filename = time() . '_' . $prefix . $file->getClientOriginalName();
        $file->move(public_path('img'), $filename);
        return 'img/' . $filename;
    }
}
