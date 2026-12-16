<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SearchService
{
    protected string $baseUrl;
    protected array $headers;
    protected string $defaultImage = 'no-photo.png';

    public function __construct()
    {
        $this->baseUrl = config('services.external_api.url');
        $this->headers =
            [
                'Version' => config('services.external_api.version'),
                'Authorization' => config('services.external_api.auth'),
            ];
    }


    public function searchProducts(string $productName, array $fapList = []): array
    {
        $payload =
            [
                'ProductName' => $productName,
                'ListAptek' => array_values($fapList),
            ];

        try {
            $response = Http::withHeaders($this->headers)->withBody(json_encode($payload, JSON_UNESCAPED_UNICODE), 'application/json')->get($this->baseUrl . 'find/');

            if ($response->successful()) {
                $data = $response->json();
                $decoded = isset($data['result']) ? json_decode($data['result'], true) : [];

                $barcodes = [];
                foreach ($decoded as $item) {
                    if (is_array($item) && !empty($item['ШтрихКод'])) {
                        $code = trim((string)$item['ШтрихКод']);
                        if ($code !== '') {
                            $barcodes[] = $code;
                        }
                    }
                }

                $images = $this->getProductImages($barcodes);
                return array_map(function ($item) use ($images) {
                    if (!is_array($item)) {
                        return $item;
                    }

                    $rawBarcode = $item['ШтрихКод'] ?? null;
                    $barcode = $rawBarcode ? trim((string)$rawBarcode) : null;

                    if ($barcode && isset($images[$barcode]) && !empty($images[$barcode])) {
                        $item['Image'] = 'https://service.megabyteplus.ru/storage/products/' . $images[$barcode];
                    } else {
                        $item['Image'] = 'https://service.megabyteplus.ru/storage/products/' . $this->defaultImage;
                    }

                    return $item;
                }, $decoded);
            }
        } catch (\Exception $e) {
            Log::error('Search exception:' . $e->getMessage());
        }
        return [];
    }

    protected function getProductImages(array $barcodes): array
    {
        if (empty($barcodes)) {
            return [];
        }

        try {
            return DB::table('productpicture_shortfilename_barcode')
                ->whereIn('BarCode', array_unique($barcodes))
                ->pluck('ShortFileName', 'BarCode')
                ->toArray();
        } catch (\Exception $e) {
            Log::error('DB Search error: ' . $e->getMessage());
            return [];
        }
    }
}
