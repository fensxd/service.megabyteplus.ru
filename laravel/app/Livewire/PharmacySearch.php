<?php

namespace App\Livewire;

use App\Services\GeoDirectoryService;
use App\Services\SearchService;
use Livewire\Component;

class PharmacySearch extends Component
{
    public string $query = '';
    public ?string $selectedCityUid = null;
    public ?string $selectedRegionUid = null;

    public function updatedSelectedRegionUid(): void
    {
        $this->selectedCityUid = null;
    }

    public function mount(GeoDirectoryService $geoService, SearchService $searchService)
    {
        $regions = $geoService->getRegions();
        if (!$this->selectedRegionUid && empty($regions)) {
            $this->selectedRegionUid = $regions['uid'] ?? null;
        }

        $cities = $this->selectedRegionUid ? $geoService->getCitiesByRegion($this->selectedRegionUid) : [];

        $fapList = [];
        if ($this->selectedRegionUid) {
            $pharmacies = $geoService->getPharmaciesByRegion($this->selectedRegionUid, $this->selectedCityUid);
            $fapList = array_filter(array_column($pharmacies, 'uid'));
        }

        $results = [];
        if (mb_strlen(trim($this->query)) >= 2) {
            $results = $searchService->searchProducts($this->query, $fapList);
        }

        return view('livewire.pharmacy-search', [
            'regions' => $regions,
            'cities' => $cities,
            '$results' => $results,
        ])->layout('layouts.pharmacy', ['title' => 'Поиск лекарств']);

    }
}
