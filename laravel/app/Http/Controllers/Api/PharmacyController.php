<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\GeoDirectoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PharmacyController extends Controller
{
  public function __construct(
    protected GeoDirectoryService $geoService
  ) {}

  public function pharmacy(Request $request): JsonResponse
  {
    $validated = $request->validate([
      'region_uid' => 'required|string',
      'city_uid' => 'nullable|string',
    ]);

    $pharmacies = $this->geoService->getPharmaciesByRegion(
      $validated['region_uid'],
      $validated['city_uid'] ?? null,
    );

    return response()->json([
      'success' => true,
      'count' => count($pharmacies),
      'data' => $pharmacies,
    ]);
  }
}
