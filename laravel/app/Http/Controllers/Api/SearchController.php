<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\SearchService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
  public function __construct(
    protected SearchService $searchService
  ) {}

  public function search(Request $request): JsonResponse
  {

    $validated = $request->validate([
      'product_name' => 'required|string|min:2',
      'fap' => 'nullable',
    ]);

    $fapList = [];
    if (!empty($validated['fap'])) {
      $fapList = is_array($validated['fap']) ? $validated['fap'] : [$validated['fap']];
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
