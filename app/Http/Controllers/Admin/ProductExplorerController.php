<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class ProductExplorerController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        
        $filters = [
            'uso' => $this->extractUniqueValues('use', 'Uso'),
            'aplicaciones' => $this->extractFromCategory(),
            'temperaturas' => $this->extractUniqueValues('colorK', 'Temperatura de Color'),
            'potencias' => $this->extractUniqueValues('power', 'Potencia (W)'),
            'ip' => $this->extractUniqueValues('ipValue', 'IP'),
            'angulo' => $this->extractUniqueValues('angle', 'Ángulo'),
            'color' => $this->extractUniqueValues('color', 'Color'),
            'cri' => $this->extractUniqueValues('criValue', 'CRI'),
            'marca' => $this->extractFromField('brand', 'Marca'),
            'tipo_luz' => $this->extractUniqueValues('typeOfLight', 'Tipo de Luz'),
            'incluye' => $this->extractUniqueValues('includes', 'Incluye'),
            'voltaje' => $this->extractUniqueValues('voltage', 'Voltaje'),
        ];

        return view('admin.products.explorer', compact('filters', 'totalProducts'));
    }

    private function extractUniqueValues($field, $label)
    {
        $values = [];
        
        Product::chunk(500, function($products) use (&$values, $field) {
            foreach ($products as $product) {
                $value = $product->pimcore_data[$field] ?? null;
                if ($value && $value !== '' && $value !== null) {
                    if (is_array($value)) {
                        foreach ($value as $v) {
                            if (!isset($values[$v])) {
                                $values[$v] = 0;
                            }
                            $values[$v]++;
                        }
                    } else {
                        if (!isset($values[$value])) {
                            $values[$value] = 0;
                        }
                        $values[$value]++;
                    }
                }
            }
        });

        ksort($values);

        return [
            'label' => $label,
            'values' => $values,
            'total' => count($values)
        ];
    }

    private function extractFromCategory()
    {
        $categories = Product::select('category', DB::raw('count(*) as count'))
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->groupBy('category')
            ->orderBy('category')
            ->get()
            ->pluck('count', 'category')
            ->toArray();

        return [
            'label' => 'Aplicaciones',
            'values' => $categories,
            'total' => count($categories)
        ];
    }

    private function extractFromField($field, $label)
    {
        $values = Product::select($field, DB::raw('count(*) as count'))
            ->whereNotNull($field)
            ->where($field, '!=', '')
            ->groupBy($field)
            ->orderBy($field)
            ->get()
            ->pluck('count', $field)
            ->toArray();

        return [
            'label' => $label,
            'values' => $values,
            'total' => count($values)
        ];
    }

    public function search($field, $value)
    {
        $products = Product::whereRaw("JSON_UNQUOTE(JSON_EXTRACT(pimcore_data, '$.{$field}')) = ?", [$value])
            ->orWhere($field, $value)
            ->paginate(20);

        return view('admin.products.search-results', compact('products', 'field', 'value'));
    }
}