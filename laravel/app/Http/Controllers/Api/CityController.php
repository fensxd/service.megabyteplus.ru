<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\GeoDirectoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CityController extends Controller
{
  public function __construct(
    protected GeoDirectoryService $geoService
  ) {}

  public function city(Request $request): JsonResponse
  {
    $validated = $request->validate([
      'region_uid' => 'required|string',
    ]);

    $cities = $this->geoService->getCitiesByRegion($validated['region_uid']);

    return response()->json([
      'success' => true,
      'count' => count($cities),
      'data' => $cities,
    ]);
  }
}
