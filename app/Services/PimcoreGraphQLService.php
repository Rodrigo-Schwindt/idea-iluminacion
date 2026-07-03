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

    public function getInspirationalImage(string $familyName, string $productName): ?string
    {
        if (!$familyName || !$productName) {
            return null;
        }

        try {
            foreach ($this->documentPathVariants($familyName, $productName, 'IMAGENES') as $basePath) {
                $imageUrl = $this->firstImageUrlFromAssetPath($basePath);
                if ($imageUrl) {
                    return $imageUrl;
                }
            }

            $productNameVariants = $this->pathSegmentVariants($productName);

            foreach ($this->pathSegmentVariants($familyName) as $familyVariant) {
                $edges = $this->getAssetListing("/IDEA/Documentos/{$familyVariant}/");
                $imageUrl = $this->findImageInEdgesByProductVariants($edges, $familyName, $productNameVariants);
                if ($imageUrl) {
                    return $imageUrl;
                }
            }

            return null;

        } catch (\Exception) {
            return null;
        }
    }

    private function findImageInEdgesByProductVariants(array $edges, string $familyName, array $productNameVariants): ?string
    {
        foreach ($productNameVariants as $productVariant) {
            $targetPath = $this->normalizePimcorePath("/IDEA/Documentos/{$familyName}/{$productVariant}/IMAGENES/");
            $images = [];

            foreach ($edges as $edge) {
                $node = $edge['node'] ?? [];
                $fullpath = $node['fullpath'] ?? null;
                $filename = urldecode($node['filename'] ?? basename((string) $fullpath));
                $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

                if (!$fullpath || !in_array($ext, ['webp', 'jpg', 'jpeg', 'png'], true)) {
                    continue;
                }

                if (!str_starts_with($this->normalizePimcorePath($fullpath), $targetPath)) {
                    continue;
                }

                $images[] = ['fullpath' => $fullpath, 'filename' => $filename];
            }

            if ($images) {
                usort($images, fn ($a, $b) => strnatcasecmp($a['filename'], $b['filename']));
                return $this->buildImageUrl($images[0]['fullpath']);
            }
        }

        return null;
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

    private function documentPathVariants(string $familyName, string $productName, string $folderName): array
    {
        $paths = [];

        foreach ($this->pathSegmentVariants($familyName) as $familyVariant) {
            foreach ($this->pathSegmentVariants($productName) as $productVariant) {
                $paths[] = "/IDEA/Documentos/{$familyVariant}/{$productVariant}/{$folderName}/";
            }
        }

        return array_values(array_unique($paths));
    }

    private function pathSegmentVariants(string $segment): array
    {
        $decoded = urldecode($segment);
        $normalized = $this->normalizePimcorePathSegment($decoded);

        $variants = [
            $segment,
            $decoded,
            $normalized,
            rawurlencode($decoded),
            rawurlencode($normalized),
        ];

        $withoutVersion = trim((string) preg_replace('/\s+\d+\.\d+/', '', $normalized));
        if ($withoutVersion && $withoutVersion !== $normalized) {
            $variants[] = $withoutVersion;
            $variants[] = rawurlencode($withoutVersion);
        }

        return array_values(array_unique(array_filter($variants, fn ($variant) => $variant !== '')));
    }

    private function normalizePimcorePathSegment(string $segment): string
    {
        $segment = urldecode($segment);
        $segment = preg_replace('/[\x{00A0}\s]+/u', ' ', $segment) ?? $segment;

        return trim($segment);
    }

    private function normalizePimcorePath(string $path): string
    {
        $path = urldecode($path);
        $path = preg_replace('/[\x{00A0}\s]+/u', ' ', $path) ?? $path;

        return trim($path);
    }

    private function getAssetListing(string $basePath): array
    {
        $filterData = ['path' => ['$like' => $basePath . '%']];
        $filterJson = json_encode($filterData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $filterEscaped = str_replace('"', '\\"', $filterJson);

        $query = '{ getAssetListing(filter: "' . $filterEscaped . '") { edges { node { ... on asset { fullpath filename } } } } }';

        $response = Http::withHeaders([
            'X-API-Key' => $this->apiKey,
            'Content-Type' => 'application/json',
        ])->post($this->endpoint, ['query' => $query]);

        if ($response->failed()) {
            return [];
        }

        return $response->json()['data']['getAssetListing']['edges'] ?? [];
    }

    private function firstImageUrlFromAssetPath(string $basePath): ?string
    {
        $images = [];

        foreach ($this->getAssetListing($basePath) as $edge) {
            $node = $edge['node'] ?? [];
            $fullpath = $node['fullpath'] ?? null;
            $filename = urldecode($node['filename'] ?? basename((string) $fullpath));
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

            if (!$fullpath || !in_array($ext, ['webp', 'jpg', 'jpeg', 'png'], true)) {
                continue;
            }

            $images[] = [
                'fullpath' => $fullpath,
                'filename' => $filename,
            ];
        }

        if (!$images) {
            return null;
        }

        usort($images, fn ($a, $b) => strnatcasecmp($a['filename'], $b['filename']));

        return $this->buildImageUrl($images[0]['fullpath']);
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
                        family {
                            ... on object_Family {
                                name
                            }
                        }
                        accesories {
                            ... on object_Accesory {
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
