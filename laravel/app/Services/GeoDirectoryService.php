<?php

namespace App\Services;

use App\Models\Apteka;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class GeoDirectoryService
{
  protected string $baseUrl;
  protected array $headers;

  public function __construct()
  {
    $this->baseUrl = config('services.external_api.url');
    $this->headers =
      [
        'Version' => config('services.external_api.version'),
        'Authorization' => config('services.external_api.auth')
      ];
  }

  public function getRegions(): array
  {
    return Cache::remember('geo_regions_list', now()->addWeek(), function () {
      $response = Http::withHeaders($this->headers)->get($this->baseUrl . 'getregions/');

      if ($response->successful()) {
        $data = $response->json();
        $decoded = isset($data['result']) ? json_decode($data['result'], true) : [];

        if (isset($decoded['Регионы']) && is_array($decoded['Регионы'])) {
          return array_map(fn($reg) =>
          [
            'name' => $reg['Регион'] ?? '',
            'uid' => $reg['УИД'] ?? '',
            'gmt' => $reg['GMT'] ?? '',
          ], $decoded['Регионы']);
        }
      }

      return [];
    });
  }


  public function getCitiesByRegion(string $regionUid): array
  {
    $cacheKey = "geo_cities_region_{$regionUid}";
    return Cache::remember($cacheKey, now()->addWeek(), function () use ($regionUid) {
      $response = Http::withHeaders($this->headers)->withBody($regionUid, 'text/plain')->get($this->baseUrl . 'getlistaptek/');

      if ($response->successful()) {
        $data = $response->json();
        $decoded = isset($data['result']) ? json_decode($data['result'], true) : [];

        if (isset($decoded['НаселенныеПункты']) && is_array($decoded['НаселенныеПункты'])) {
          return array_map(fn($city) =>
          [
            'name' => $city['Наименование'] ?? '',
            'uid' => $city['УИД'] ?? '',
          ], $decoded['НаселенныеПункты']);
        }
      }

      return [];
    });
  }


  public function getPharmaciesByRegion(string $regionUid, ?string $cityUid = null): array
  {
    $cacheKey = "geo_pharmacies_region_{$regionUid}";

    $allPharmacies = Cache::remember($cacheKey, now()->addDay(), function () use ($regionUid) {

      $response = Http::withHeaders($this->headers)->withBody($regionUid, 'text/plain')->get($this->baseUrl . 'getlistaptek/');

      if ($response->successful()) {
        $data = $response->json();
        $decoded = isset($data['result']) ? json_decode($data['result'], true) : [];

        if (isset($decoded['Аптеки']) && is_array($decoded['Аптеки'])) {

          $mapped = array_map(function ($apteka) {
            $rawSchedule = $apteka['ГрафикРаботы'] ?? [];
            if (is_string($rawSchedule)) {
              $rawSchedule = json_decode($rawSchedule, true) ?: [];
            }
            return
              [
                'name' => $apteka['Наименование'] ?? '',
                'uid' => $apteka['УИД'] ?? '',
                'organization' => $apteka['Организация'] ?? '',
                'inn' => $apteka['ОрганиацияИНН'] ?? '',
                'address' => $apteka['Адрес'] ?? '',
                'longitude' => $apteka['ГеоДолгота'] ?? '',
                'latitude' => $apteka['ГеоШирота'] ?? '',
                'city_uid' => $apteka['НаселенныйПунктУИД'] ?? '',
                'schedule' => $rawSchedule,
              ];
          }, $decoded['Аптеки']);

          foreach ($mapped as $item) {
            if (!empty($item['uid'])) {
              Apteka::updateOrCreate(
                ['uid' => $item['uid']],
                [
                  'name' => $item['name'] ?? 'нет названия',
                  'address' => $item['address'] ?? null,
                  'is_active' => true,
                ]
              );
            }
          }

          return $mapped;
        }
      }

      return [];
    });

    $hiddenUids = Apteka::where('is_force_hidden', true)->pluck('uid')->toArray();
    if (!empty($hiddenUids)) {
      $allPharmacies = array_values(array_filter(
        $allPharmacies,
        fn($item) => !in_array($item['uid'], $hiddenUids)
      ));
    }


    if ($cityUid) {
      return array_values(array_filter(
        $allPharmacies,
        fn($item) => ($item['city_uid'] ?? '') === $cityUid
      ));
    }
    return $allPharmacies;
  }
}
