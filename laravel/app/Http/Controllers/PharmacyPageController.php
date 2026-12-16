<?php

namespace App\Http\Controllers;

use App\Services\GeoDirectoryService;
use App\Services\SearchService;
use http\Env\Request;
use Illuminate\View\View;

class PharmacyPageController extends Controller
{
    public function __construct(
        protected GeoDirectoryService $geoService,
        protected SearchService       $searchService,
    )
    {
    }

    public function index(): View
    {
        return view('pharmacy.index', [
            'title' => 'Поиск лекарств в аптеках',
            'meta_description' => 'Наличие, цены, остатки и расположение медицинских товаров, препаратов, БАДов в аптеках регионов.'
        ]);
    }

    public function city(string $regionUid, ?string $cityUid = null): View
    {
        $pharmacies = $this->geoService->getPharmaciesByRegion($regionUid, $cityUid) [3];
        return view('pharmacy.city', [
            'pharmacies' => $pharmacies,
            'cityUid' => $cityUid,
            'regionUid' => $regionUid,
        ]);
    }

    public function product(string $id, Request $request): View
    {
        return view('pharmacy.product', [
            'productId' => $id,
        ]);
    }
}
