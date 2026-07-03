<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Imports\ProductCategoryTemplateImport;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class ProductCategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = ProductCategory::withCount('products');
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%");
        }
        $categories = $query->get();
        return view('admin.product-categories.index', compact('categories'));
    }

    public function edit(ProductCategory $productCategory)
    {
        $sections = $productCategory->getSections();
        return view('admin.product-categories.edit', compact('productCategory', 'sections'));
    }

    public function update(Request $request, ProductCategory $productCategory)
    {
        $rules = [
            'category_title' => 'nullable|string|max:255',
            'category_banner' => 'nullable|image|max:2048',
            'category_description' => 'nullable|string',
            'custom_title' => 'nullable|string|max:255',
            'custom_description' => 'nullable|string',
            'custom_description1' => 'nullable|string',
            'custom_description2' => 'nullable|string',
            'custom_image' => 'nullable|image|max:2048',
            'custom_image_position' => 'nullable|in:top,center,bottom',
            'custom_url' => 'nullable|url|max:500',
            'buddy_title' => 'nullable|string|max:255',
            'buddy_title2' => 'nullable|string|max:255',
            'buddy_image' => 'nullable|image|max:2048',
            'buddy_image2' => 'nullable|image|max:2048',
            'buddy_description' => 'nullable|string',
            'buddy2_title' => 'nullable|string|max:255',
            'buddy2_title2' => 'nullable|string|max:255',
            'buddy2_image' => 'nullable|image|max:2048',
            'buddy2_image2' => 'nullable|image|max:2048',
            'buddy2_description' => 'nullable|string',
            'buddy3_title' => 'nullable|string|max:255',
            'buddy3_title2' => 'nullable|string|max:255',
            'buddy3_image' => 'nullable|image|max:2048',
            'buddy3_image2' => 'nullable|image|max:2048',
            'buddy3_description' => 'nullable|string',
            'custom1_title' => 'nullable|string|max:255',
            'custom1_description' => 'nullable|string',
            'custom1_image' => 'nullable|image|max:2048',
            'custom1_image_position' => 'nullable|in:top,center,bottom',
            'custom1_url' => 'nullable|url|max:500',
            'custom2_title' => 'nullable|string|max:255',
            'custom2_description' => 'nullable|string',
            'custom2_image' => 'nullable|image|max:2048',
            'custom2_image_position' => 'nullable|in:top,center,bottom',
            'custom2_url' => 'nullable|url|max:500',
            'custom3_title' => 'nullable|string|max:255',
            'custom3_description' => 'nullable|string',
            'custom3_image' => 'nullable|image|max:2048',
            'custom3_image_position' => 'nullable|in:top,center,bottom',
            'custom4_image' => 'nullable|image|max:2048',
            'custom4_image_position' => 'nullable|in:top,center,bottom',
            'custom5_image' => 'nullable|image|max:2048',
            'custom5_image_position' => 'nullable|in:top,center,bottom',
            'download' => 'nullable|file|max:10240',
            'download2' => 'nullable|file|max:10240',
            'download3' => 'nullable|file|max:10240',
            'download4' => 'nullable|file|max:10240',
            'is_active' => 'nullable|in:0,1',
        ];

        for ($i = 1; $i <= 9; $i++) {
            $rules["custom_imageca{$i}"] = 'nullable|image|max:2048';
            $rules["custom_imageca{$i}_position"] = 'nullable|in:top,center,bottom';
        }

        $validated = $request->validate($rules);
        $validated['is_active'] = $request->input('is_active', 0);

        $imageFields = [
            'category_banner', 'custom_image', 
            'buddy_image', 'buddy_image2', 
            'buddy2_image', 'buddy2_image2', 
            'buddy3_image', 'buddy3_image2', 
            'custom1_image', 'custom2_image', 'custom3_image', 
            'custom4_image', 'custom5_image'
        ];

        for ($i = 1; $i <= 9; $i++) {
            $imageFields[] = "custom_imageca{$i}";
        }
        
        foreach ($imageFields as $field) {
            if ($request->input("delete_{$field}") == '1') {
                if ($productCategory->$field && file_exists(public_path($productCategory->$field))) {
                    unlink(public_path($productCategory->$field));
                }
                $validated[$field] = null;
            } elseif ($request->hasFile($field)) {
                if ($productCategory->$field && file_exists(public_path($productCategory->$field))) {
                    unlink(public_path($productCategory->$field));
                }

                $file = $request->file($field);
                $filename = time() . '_' . $field . '_' . Str::slug($productCategory->name) . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('img/categories'), $filename);
                $validated[$field] = 'img/categories/' . $filename;
            }
        }

        $downloadFields = ['download', 'download2', 'download3', 'download4'];
        
        foreach ($downloadFields as $field) {
            if ($request->hasFile($field)) {
                if ($productCategory->$field && file_exists(public_path($productCategory->$field))) {
                    unlink(public_path($productCategory->$field));
                }
                
                $file = $request->file($field);
                $filename = time() . '_' . $field . '_' . Str::slug($productCategory->name) . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('downloads/categories'), $filename);
                $validated[$field] = 'downloads/categories/' . $filename;
            }
        }

        $productCategory->update($validated);

        Cache::forget('product_filters_v2');

        return redirect()
            ->route('admin.product-categories.index')
            ->with('success', 'Categoría actualizada correctamente');
    }

    public function exportTemplate()
    {
        $categories = ProductCategory::orderBy('name')->get(['id', 'name', 'template']);

        $handle = fopen('php://temp', 'w');
        fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));
        fputcsv($handle, ['id', 'name', 'template'], ';');

        foreach ($categories as $category) {
            fputcsv($handle, [$category->id, $category->name, $category->template ?? ''], ';');
        }

        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return response($csv)
            ->header('Content-Type', 'text/csv; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="categorias-plantillas.csv"');
    }

    public function importTemplate(Request $request)
    {
        $request->validate([
            'excel' => 'required|mimes:xlsx,xls,csv|max:2048',
        ]);

        Excel::import(new ProductCategoryTemplateImport, $request->file('excel'));

        return back()->with('success', 'Plantillas importadas correctamente.');
    }
}
