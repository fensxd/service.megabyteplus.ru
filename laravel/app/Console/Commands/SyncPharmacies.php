<?php

namespace App\Console\Commands;

use App\Models\Apteka;
use App\Services\GeoDirectoryService;
use Illuminate\Console\Command;

class SyncPharmacies extends Command
{
  protected $signature = 'app:sync-pharmacies';
  protected $description = 'Command description';

  public function handle(GeoDirectoryService $geoService): int
  {
    $this->info("начало синхронизации");

    try {
      $regions = $geoService->getRegions();
    } catch (\Exception $e) {
      $this->error('Не удалось вернуть список регионов, ошибка: ' . $e->getMessage());
      return self::FAILURE;
    }

    $totalCount = 0;
    foreach ($regions as $region) {
      $regionUID = $region['uid'] ?? null;
      if (!$regionUID) continue;

      $this->line("Загрузка аптек в регионе  {$region['name']}");
      $pharmacies = $geoService->getPharmaciesByRegion($regionUID);

      foreach ($pharmacies as $apteka) {
        Apteka::updateOrCreate(
          ['uid' => $apteka['uid']],
          [
            'name' => $apteka['name'] ?? 'нет названия',
            'address' => $apteka['address'] ?? null,
            'is_active' => true,
          ]
        );
        $totalCount++;
      }
    }

    $this->info("конец синхронизации, обработано: {$totalCount}");
    return self::SUCCESS;
  }
}