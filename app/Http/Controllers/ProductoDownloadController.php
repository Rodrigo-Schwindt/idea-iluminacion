<?php

namespace App\Http\Controllers;

use App\Models\Download;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProductoDownloadController extends Controller
{
    private array $types = [
        'catalogo'    => ['field' => 'catalog_url',    'category' => 'Catálogo',           'ext' => 'pdf'],
        'cad'         => ['field' => 'cad_url',         'category' => 'Bloques CAD',         'ext' => 'rar'],
        'fotometrico' => ['field' => 'photometric_url', 'category' => 'Curvas Fotométricas', 'ext' => 'rar'],
        'ficha-tecnica' => ['field' => null,            'category' => 'Ficha Técnica',       'ext' => 'pdf'],
    ];

    public function download($productId, $type)
    {
        if (!array_key_exists($type, $this->types)) {
            abort(404);
        }

        $product = Product::where('id', $productId)->where('is_active', true)->firstOrFail();

        $sourceProduct = $product;
        if ($product->esVariante()) {
            $family = $product->getFamilyName();
            if ($family) {
                $padre = Product::where('is_active', true)
                    ->padres()
                    ->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(pimcore_data, '$.fullpath')) LIKE ?", ["%/{$family}/%"])
                    ->first();
                if ($padre) {
                    $sourceProduct = $padre;
                }
            }
        }

        $meta = $this->types[$type];

        if ($type === 'ficha-tecnica') {
            $externalUrl = '/producto/' . $productId . '/ficha-tecnica';
            $filename = 'ficha-tecnica-' . ($product->name ?? $productId) . '.pdf';
        } else {
            $field = $meta['field'];
            $externalUrl = $sourceProduct->$field;
            if (!$externalUrl) {
                abort(404);
            }
            $filename = basename(urldecode($externalUrl));
        }

        $cliente = Auth::guard('cliente')->user();
        if ($cliente) {
            $title = $meta['category'] . ' - ' . ($sourceProduct->name ?? '');

            $download = Download::firstOrCreate(
                ['external_url' => $externalUrl],
                [
                    'title'     => $title,
                    'file_name' => $filename,
                    'file_type' => $meta['ext'],
                    'file_size' => 0,
                    'category'  => $meta['category'],
                    'is_active' => true,
                    'file_path'  => $externalUrl,
                ]
            );

            if ($cliente->downloads()->where('downloads.id', $download->id)->exists()) {
                $cliente->downloads()->updateExistingPivot($download->id, [
                    'download_count'      => DB::raw('download_count + 1'),
                    'last_downloaded_at'  => now(),
                ]);
            } else {
                $cliente->downloads()->attach($download->id, [
                    'download_count'     => 1,
                    'last_downloaded_at' => now(),
                ]);
            }
        }

        if ($type === 'ficha-tecnica') {
            return redirect($externalUrl);
        }

        return redirect()->away($externalUrl);
    }
}
