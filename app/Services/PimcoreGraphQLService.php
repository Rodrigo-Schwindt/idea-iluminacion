<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PimcoreGraphQLService
{
    private string $endpoint;
    private string $apiKey;
    private string $baseUrl;

    public function __construct()
    {
        $this->endpoint = 'https://pim.ideailuminacion.com.ar/pimcore-graphql-webservices/productExport';
        $this->baseUrl = 'https://pim.ideailuminacion.com.ar';
        $this->apiKey = config('services.pimcore.api_key');
    }

    public function getAllProducts(): array
    {
        try {
            $query = $this->buildQuery();
            $removedFields = [];

            for ($attempt = 0; $attempt < 10; $attempt++) {
                $response = Http::timeout(120)->withHeaders([
                    'X-API-Key' => $this->apiKey,
                    'Content-Type' => 'application/json',
                ])->post($this->endpoint, [
                    'query' => $query
                ]);

                if ($response->failed()) {
                    Log::error('Pimcore API Error', [
                        'status' => $response->status(),
                        'body' => $response->body()
                    ]);
                    throw new \Exception('Error al conectar con Pimcore API');
                }

                $data = $response->json();

                if (empty($data['errors'])) {
                    return $data['data']['getProductListing']['edges'] ?? [];
                }

                $invalidFields = $this->extractInvalidGraphQLFields($data['errors']);

                if (!$invalidFields) {
                    Log::error('Pimcore GraphQL Error', [
                        'errors' => $data['errors'],
                    ]);

                    $message = $data['errors'][0]['message'] ?? 'Error GraphQL al obtener productos de Pimcore';
                    throw new \Exception($message);
                }

                foreach ($invalidFields as $field) {
                    if (in_array($field, $removedFields, true)) {
                        continue;
                    }

                    $updatedQuery = $this->removeGraphQLField($query, $field);

                    if ($updatedQuery === $query) {
                        Log::error('Pimcore GraphQL Error', [
                            'errors' => $data['errors'],
                        ]);

                        throw new \Exception("No se pudo remover el campo inválido {$field} de la query de Pimcore");
                    }

                    $query = $updatedQuery;
                    $removedFields[] = $field;
                }

                Log::warning('Campos removidos de la query de Pimcore porque ya no existen en GraphQL', [
                    'fields' => $removedFields,
                ]);
            }

            throw new \Exception('No se pudo obtener productos de Pimcore luego de remover campos inválidos');
            
        } catch (\Exception $e) {
            Log::error('Error en PimcoreGraphQLService: ' . $e->getMessage());
            throw $e;
        }
    }

    private function extractInvalidGraphQLFields(array $errors): array
    {
        $fields = [];

        foreach ($errors as $error) {
            $message = $error['message'] ?? '';

            if (preg_match('/Cannot query field "([^"]+)"/', $message, $matches)) {
                $fields[] = $matches[1];
            }
        }

        return array_values(array_unique($fields));
    }

    private function removeGraphQLField(string $query, string $field): string
    {
        $lines = preg_split('/\R/', $query);

        foreach ($lines as $index => $line) {
            if (!preg_match('/^\s*' . preg_quote($field, '/') . '\b/', $line)) {
                continue;
            }

            if (!str_contains($line, '{')) {
                array_splice($lines, $index, 1);
                return implode(PHP_EOL, $lines);
            }

            $depth = 0;
            $endIndex = $index;

            for ($i = $index; $i < count($lines); $i++) {
                $depth += substr_count($lines[$i], '{');
                $depth -= substr_count($lines[$i], '}');

                if ($depth <= 0) {
                    $endIndex = $i;
                    break;
                }
            }

            array_splice($lines, $index, $endIndex - $index + 1);
            return implode(PHP_EOL, $lines);
        }

        return $query;
    }

    public function getProductDocuments(string $familyName, string $productName): array
    {
        $empty = ['catalog_url' => null, 'cad_url' => null, 'photometric_url' => null];

        if (!$familyName || !$productName) {
            return $empty;
        }

        try {
            $basePath = '/IDEA/Documentos/' . $familyName . '/' . $productName . '/';
            $filterData = ['path' => ['$like' => $basePath . '%']];
            $filterJson = json_encode($filterData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            $filterEscaped = str_replace('"', '\\"', $filterJson);

            $query = '{ getAssetListing(filter: "' . $filterEscaped . '") { edges { node { ... on asset { fullpath filename } } } } }';

            $response = Http::withHeaders([
                'X-API-Key' => $this->apiKey,
                'Content-Type' => 'application/json',
            ])->post($this->endpoint, ['query' => $query]);

            if ($response->failed()) {
                return $empty;
            }

            $edges = $response->json()['data']['getAssetListing']['edges'] ?? [];

            $catalogUrl = null;
            $cadUrl = null;
            $photometricUrl = null;

            foreach ($edges as $edge) {
                $node = $edge['node'] ?? [];
                $fullpath = $node['fullpath'] ?? '';
                $filename = $node['filename'] ?? '';

                $decodedPath = urldecode($fullpath);
                $ext = strtolower(pathinfo(urldecode($filename), PATHINFO_EXTENSION));

                if (!$catalogUrl && str_contains($decodedPath, '/CATALOGO/') && $ext === 'pdf') {
                    $catalogUrl = $this->buildImageUrl($fullpath);
                }

                if (!$cadUrl && str_contains($decodedPath, '/BLOQUES CAD/') && $ext === 'rar') {
                    $cadUrl = $this->buildImageUrl($fullpath);
                }

                if (!$photometricUrl && str_contains($decodedPath, '/CURVAS FOTOMETRICAS/') && $ext === 'rar') {
                    $photometricUrl = $this->buildImageUrl($fullpath);
                }

                if ($catalogUrl && $cadUrl && $photometricUrl) {
                    break;
                }
            }

            return [
                'catalog_url' => $catalogUrl,
                'cad_url' => $cadUrl,
                'photometric_url' => $photometricUrl,
            ];

        } catch (\Exception $e) {
            Log::error('Error en getProductDocuments: ' . $e->getMessage());
            return $empty;
        }
    }

    private function encodeFullpath(string $path): string
    {
        $parts = explode('/', $path);
        $encodedParts = array_map(function($part) {
            return $part === '' ? '' : rawurlencode($part);
        }, $parts);
        return implode('/', $encodedParts);
    }

    public function getCarpetasDeFamilias(): array
    {
        try {
            $response = Http::timeout(60)->withHeaders([
                'X-API-Key' => $this->apiKey,
                'Content-Type' => 'application/json',
            ])->post($this->endpoint, [
                'query' => '{ getObjectFolder(fullpath: "/IDEA/Productos") { children { __typename ... on object_folder { key } } } }',
            ]);

            return collect($response->json('data.getObjectFolder.children') ?? [])
                ->where('__typename', 'object_folder')
                ->pluck('key')
                ->filter()
                ->values()
                ->all();
        } catch (\Throwable $e) {
            Log::warning('No se pudieron leer las carpetas de familias de Pimcore', ['error' => $e->getMessage()]);

            return [];
        }
    }

    public function estadoPublicacion(array $pimcoreIds): array
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $pimcoreIds))));
        $estados = [];

        foreach (array_chunk($ids, 50) as $chunk) {
            try {
                $partes = [];

                foreach ($chunk as $i => $id) {
                    $partes[] = "p{$i}: getProduct(id: {$id}) { published }";
                }

                $response = Http::timeout(120)->withHeaders([
                    'X-API-Key' => $this->apiKey,
                    'Content-Type' => 'application/json',
                ])->post($this->endpoint, [
                    'query' => '{ '.implode(' ', $partes).' }',
                ]);

                $data = $response->successful() ? $response->json('data') : null;

                if (!is_array($data)) {
                    continue;
                }

                foreach ($chunk as $i => $id) {
                    if (!array_key_exists("p{$i}", $data)) {
                        continue;
                    }

                    $nodo = $data["p{$i}"];

                    $estados[(string) $id] = match (true) {
                        $nodo === null => 'eliminado',
                        !empty($nodo['published']) => 'publicado',
                        default => 'despublicado',
                    };
                }
            } catch (\Throwable $e) {
                Log::warning('No se pudo consultar el estado de publicación en Pimcore', [
                    'ids' => $chunk,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return $estados;
    }

    public function getContextGalleryImage(?array $contextGallery): ?string
    {
        foreach ($contextGallery ?? [] as $item) {
            $fullpath = $item['image']['fullpath'] ?? null;

            if (!$fullpath) {
                continue;
            }

            $ext = strtolower(pathinfo(urldecode($fullpath), PATHINFO_EXTENSION));

            if (in_array($ext, ['webp', 'jpg', 'jpeg', 'png'], true)) {
                return $this->buildImageUrl($fullpath);
            }

            $copiaLocal = $this->guardarAssetSinExtension($item['image']['id'] ?? null);

            if ($copiaLocal) {
                return $copiaLocal;
            }
        }

        return null;
    }

    private function guardarAssetSinExtension($assetId): ?string
    {
        if (!$assetId || !ctype_digit((string) $assetId)) {
            return null;
        }

        try {
            $info = $this->consultarAsset((int) $assetId, 'type mimetype modificationDate');

            if (($info['type'] ?? null) !== 'image') {
                return null;
            }

            $carpeta = 'pimcore-assets';
            $directorio = public_path($carpeta);
            $base = $assetId.'-'.($info['modificationDate'] ?? '0');

            $existente = glob($directorio.'/'.$base.'.*') ?: [];

            if ($existente) {
                return '/'.$carpeta.'/'.basename($existente[0]);
            }

            $contenido = base64_decode((string) ($this->consultarAsset((int) $assetId, 'data')['data'] ?? ''), true);

            if (!$contenido) {
                return null;
            }

            $ext = $this->extensionPorContenido($contenido) ?? [
                'image/webp' => 'webp',
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
            ][$info['mimetype'] ?? ''] ?? null;

            if (!$ext) {
                return null;
            }

            if (!is_dir($directorio)) {
                mkdir($directorio, 0755, true);
            }

            foreach (glob($directorio.'/'.$assetId.'-*') ?: [] as $anterior) {
                @unlink($anterior);
            }

            file_put_contents($directorio.'/'.$base.'.'.$ext, $contenido);

            return '/'.$carpeta.'/'.$base.'.'.$ext;
        } catch (\Throwable $e) {
            Log::warning('No se pudo guardar el asset sin extensión de Pimcore', [
                'asset_id' => $assetId,
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    private function consultarAsset(int $assetId, string $campos): array
    {
        $response = Http::timeout(120)->withHeaders([
            'X-API-Key' => $this->apiKey,
            'Content-Type' => 'application/json',
        ])->post($this->endpoint, [
            'query' => '{ getAsset(id: '.$assetId.') { '.$campos.' } }',
        ]);

        return $response->json('data.getAsset') ?? [];
    }

    private function extensionPorContenido(string $contenido): ?string
    {
        return match (true) {
            str_starts_with($contenido, "\xFF\xD8\xFF") => 'jpg',
            str_starts_with($contenido, "\x89PNG") => 'png',
            substr($contenido, 0, 4) === 'RIFF' && substr($contenido, 8, 4) === 'WEBP' => 'webp',
            default => null,
        };
    }

    public function buildImageUrl(?string $fullpath): ?string
    {
        if (!$fullpath) {
            return null;
        }

        return $this->baseUrl . $fullpath;
    }

    private function buildQuery(): string
    {
        return <<<'GRAPHQL'
        {
            getProductListing {
                edges {
                    node {
                        id
                        code
                        key
                        name
                        price
                        brand
                        category
                        Tech
                        anexo1Erp
                        anexo2Erp
                        angle
                        childrenSortBy
                        classValue
                        classname
                        codeAux
                        codigoAgrupa
                        codigoProductoERP
                        color
                        colorK
                        comments
                        condition
                        control
                        creationDate
                        creationDate1
                        current
                        criValue
                        cutOut
                        dateOfNextEntry
                        dimensions
                        discontinued
                        driverBrand
                        driverModel
                        entity
                        fastenSE
                        filename
                        flux
                        frequency
                        fullpath
                        ikValue
                        inMasterBoxQty
                        incDec
                        includedInCert
                        includedInLdp
                        includedInOrders
                        includes
                        index
                        ipValue
                        ldp
                        ledModel
                        listaDePrecio
                        lmW
                        minimumPurchaseQty
                        modificationDate
                        nationalImported
                        objectType
                        origin
                        plint
                        power
                        productType
                        published
                        r9Value
                        releaseDate
                        replacesTheCode
                        sdcmValue
                        sellingUnit
                        simiCode
                        simiDescript2
                        simiDescription
                        status
                        supplier
                        supplierName
                        texLDP
                        textWarningLDP
                        typeOfLicence
                        typeOfLight
                        ugrValue
                        updateDate
                        use
                        void
                        voltage
                        voltageUom
                        weight
                        productImage {
                            fullpath
                            filename
                            id
                        }
                        twoDImage {
                            fullpath
                            filename
                            id
                        }
                        aditionalLDP {
                            fullpath
                            filename
                            id
                        }
                        lightDiagram {
                            fullpath
                            filename
                            id
                        }
                        surface {
                            ... on object_Surface {
                                iconImageIdea {
                                    fullpath
                                    id
                                }
                                name
                                aplicationType
                                surface
                            }
                        }
                        contextGallery {
                            image {
                                fullpath
                                id
                                filename
                            }
                        }
                        fluxGallery {
                            image {
                                fullpath
                            }
                        }
                        luxToDistanceGallery {
                            image {
                                fullpath
                            }
                        }
                        family {
                            ... on object_Family {
                                name
                            }
                        }
                        accesories {
                            ... on object_Accesory {
                                code
                                name
                                color
                                dimensions
                                accesoryCategory
                                use
                                condition
                                control
                                mainImage {
                                    fullpath
                                }
                                twoDImage {
                                    fullpath
                                }
                                sticker {
                                    ... on asset {
                                        fullpath
                                    }
                                }
                                installationInstructions {
                                    ... on asset {
                                        fullpath
                                    }
                                }
                                parent {
                                    ... on object_Accesory {
                                        mainImage {
                                            fullpath
                                        }
                                        code
                                        name
                                    }
                                }
                            }
                        }
                        dimValue {
                            ... on object_Dim {
                                name
                                id
                            }
                        }
                        driverFormat {
                            ... on object_DriverFormat {
                                name
                                id
                            }
                        }
                        sticker {
                            ... on asset {
                                fullpath
                            }
                        }
                        cadBlocks {
                            element {
                                ... on asset {
                                    fullpath
                                }
                            }
                        }
                        InstallationsInstructions {
                            ... on asset {
                                fullpath
                            }
                        }
                        photometricCurves {
                            ... on asset {
                                fullpath
                            }
                        }
                    }
                }
            }
        }
        GRAPHQL;
    }
}
