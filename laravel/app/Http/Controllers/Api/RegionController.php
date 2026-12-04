<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\GeoDirectoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RegionController extends Controller
{
  public function __construct(
    protected GeoDirectoryService $geoService
  ) {}

  public function index(): JsonResponse
  {
    $regions = $this->geoService->getRegions();

    return response()->json([
      'success' => true,
      'count' => count($regions),
      'data' => $regions,
    ]);
  }
}
