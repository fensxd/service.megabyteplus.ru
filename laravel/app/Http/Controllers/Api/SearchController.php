<?php

namespace App\Http\Controllers\Api;

use App\Services\GeoDirectoryService;
use App\Services\SearchService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;


class SearchController extends Controller
{
    public function __construct(
        protected SearchService       $searchService,
        protected GeoDirectoryService $geoService
    )
    {
    }

    public function search(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_name' => 'required|string|min:2',
            'region_uid' => 'nullable|string',
            'city_uid' => 'nullable|string'
        ]);

        $fapList = [];
        if (!empty($validated['region_uid'])) {
            $pharmacies = $this->geoService->getPharmaciesByRegion($validated['region_uid'], $validated['city_uid'] ?? null);
            $fapList = array_filter(array_column($pharmacies, 'uid'));
        }

        $results = $this->searchService->searchProducts(
            $validated['product_name'],
            $fapList
        );

        return response()->json([
            'success' => true,
            'count' => count($results),
            'data' => $results,
        ]);
    }
}
