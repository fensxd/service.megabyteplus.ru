@extends('layouts.pharmacy')

@section('content')
    <div x-data="pharmacySearch()" class="container my-4">

        <!-- Верхняя плашка: Текущий регион и кнопка смены -->
        <div class="d-flex align-items-center justify-content-between mb-3 bg-white p-3 rounded-4 shadow-sm border">
            <div class="d-flex align-items-center gap-2">
                <span class="text-muted small">Ваш регион:</span>
                <span class="fw-bold text-dark fs-6" x-text="selectedRegionName || 'Регион не выбран'"></span>
            </div>

            <button type="button"
                    class="btn btn-outline-primary btn-sm rounded-pill px-3"
                    data-bs-toggle="modal"
                    data-bs-target="#regionModal">
                <i class="bi bi-geo-alt-fill me-1"></i>Сменить регион
            </button>
        </div>

        <!-- Основная карточка поиска -->
        <div class="card shadow-sm border-0 rounded-4 mb-4">
            <div class="card-body p-4">
                <h4 class="fw-bold mb-3 text-primary">
                    <i class="bi bi-capsule-pill me-2"></i>Поиск лекарств в аптеках
                </h4>

                <div class="row g-3 mb-3">
                    <!-- 1. Выбор Города -->
                    <div class="col-md-6">
                        <label class="form-label text-muted small fw-semibold">НАСЕЛЁННЫЙ ПУНКТ</label>
                        <select x-model="selectedCityUid"
                                @change="onCityChange()"
                                :disabled="!cities.length"
                                class="form-select form-select-lg rounded-3 fs-6 disabled:opacity-50">
                            <option value="">Все населённые пункты</option>
                            <template x-for="city in cities" :key="city.uid">
                                <option :value="city.uid" x-text="city.name"></option>
                            </template>
                        </select>
                    </div>

                    <!-- 2. Выбор Аптеки / ФАП -->
                    <div class="col-md-6">
                        <label class="form-label text-muted small fw-semibold">АПТЕКА / ФАП</label>
                        <select x-model="selectedPharmacyUid"
                                @change="search()"
                                :disabled="!pharmacies.length"
                                class="form-select form-select-lg rounded-3 fs-6 disabled:opacity-50">
                            <option value="">Все аптеки и ФАП</option>
                            <template x-for="pharm in pharmacies" :key="pharm.uid">
                                <option :value="pharm.uid"
                                        x-text="pharm.name + (pharm.address ? ' (' + pharm.address + ')' : '')"></option>
                            </template>
                        </select>
                    </div>
                </div>

                <!-- Строка поиска -->
                <div class="position-relative">
                    <input type="text"
                           x-model="query"
                           @input.debounce.300ms="search()"
                           placeholder="Введите название препарата, БАД или штрихкод..."
                           class="form-control form-control-lg ps-5 rounded-3 border-2">
                    <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted fs-5"></i>
                </div>
            </div>
        </div>

        <!-- Таблица результатов -->
        <div x-show="loading" class="text-center py-5" x-cloak>
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status"></div>
            <div class="mt-2 text-muted">Идёт поиск в базе данных...</div>
        </div>

        <div x-show="!loading && searched" x-cloak>
            <template x-if="results.length > 0">
                <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                            <tr>
                                <th>Наименование</th>
                                <th>Аптека / Адрес</th>
                                <th class="text-center">Наличие</th>
                                <th class="text-end">Цена</th>
                            </tr>
                            </thead>
                            <tbody>
                            <template x-for="(item, idx) in results" :key="idx">
                                <tr>
                                    <td>
                                        <div class="fw-bold text-dark"
                                             x-text="item.Наименование || item.ProductName || 'Без названия'"></div>
                                        <template x-if="item.ШтрихКод">
                                            <small class="text-muted" x-text="'Штрихкод: ' + item.ШтрихКод"></small>
                                        </template>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-primary" x-text="item.Аптека || 'Аптека'"></div>
                                        <small class="text-muted" x-text="item.Адрес || ''"></small>
                                    </td>
                                    <td class="text-center">
                                        <span
                                            class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-2"
                                            x-text="(item.Количество || 0) + ' шт.'"></span>
                                    </td>
                                    <td class="text-end fw-bold text-primary fs-5"
                                        x-text="Number(item.Цена || 0).toLocaleString('ru-RU', {minimumFractionDigits: 2}) + ' ₽'">
                                    </td>
                                </tr>
                            </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </template>

            <template x-if="results.length === 0">
                <div class="card border-0 shadow-sm rounded-4 text-center p-5 text-muted">
                    <i class="bi bi-emoji-frown fs-1 mb-2"></i>
                    По запросу «<strong x-text="query"></strong>» ничего не найдено.
                </div>
            </template>
        </div>

        <!-- Модальное окно выбора региона (Bootstrap 5) -->
        <div class="modal fade" id="regionModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-4 border-0">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold">Выберите ваш регион</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
                    </div>
                    <div class="modal-body">
                        <div class="list-group list-group-flush">
                            <template x-for="reg in regions" :key="reg.uid">
                                <button type="button"
                                        class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3"
                                        :class="{'active fw-bold': reg.uid === selectedRegionUid}"
                                        @click="selectRegion(reg)"
                                        data-bs-dismiss="modal">
                                    <span x-text="reg.name"></span>
                                    <i x-show="reg.uid === selectedRegionUid"
                                       class="bi bi-check-circle-fill text-primary"></i>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script>
        function pharmacySearch() {
            return {
                query: '',
                selectedRegionUid: localStorage.getItem('selectedRegionUid') || '',
                selectedRegionName: localStorage.getItem('selectedRegionName') || '',
                selectedCityUid: '',
                selectedPharmacyUid: '',
                regions: [],
                cities: [],
                pharmacies: [],
                results: [],
                loading: false,
                searched: false,

                async init() {
                    await this.loadRegions();
                    if (this.selectedRegionUid) {
                        await this.loadCities();
                        await this.loadPharmacies();
                    }
                },

                async loadRegions() {
                    try {
                        const res = await fetch('/api/v1/regions');
                        if (res.ok) {
                            const json = await res.json();
                            this.regions = json.data || [];

                            // Если регион ещё не выбирали, берем первый из списка
                            if (!this.selectedRegionUid && this.regions.length > 0) {
                                this.selectRegion(this.regions);
                            }
                        }
                    } catch (e) {
                        console.error('Ошибка загрузки регионов:', e);
                    }
                },

                async selectRegion(region) {
                    this.selectedRegionUid = region.uid;
                    this.selectedRegionName = region.name;
                    localStorage.setItem('selectedRegionUid', region.uid);
                    localStorage.setItem('selectedRegionName', region.name);

                    this.selectedCityUid = '';
                    this.selectedPharmacyUid = '';

                    await this.loadCities();
                    await this.loadPharmacies();

                    if (this.query.length >= 2) this.search();
                },

                async loadCities() {
                    if (!this.selectedRegionUid) return;
                    try {
                        const res = await fetch(`/api/v1/cities?region_uid=${this.selectedRegionUid}`);
                        if (res.ok) {
                            const json = await res.json();
                            this.cities = json.data || [];
                        }
                    } catch (e) {
                        console.error('Ошибка загрузки городов:', e);
                    }
                },

                async onCityChange() {
                    this.selectedPharmacyUid = '';
                    await this.loadPharmacies();
                    if (this.query.length >= 2) this.search();
                },

                async loadPharmacies() {
                    if (!this.selectedRegionUid) return;
                    try {
                        let url = `/api/v1/pharma?region_uid=${this.selectedRegionUid}`;
                        if (this.selectedCityUid) {
                            url += `&city_uid=${this.selectedCityUid}`;
                        }
                        const res = await fetch(url);
                        if (res.ok) {
                            const json = await res.json();
                            this.pharmacies = json.data || [];
                        }
                    } catch (e) {
                        console.error('Ошибка загрузки аптек:', e);
                    }
                },

                async search() {
                    if (this.query.trim().length < 2) {
                        this.results = [];
                        this.searched = false;
                        return;
                    }

                    this.loading = true;
                    try {
                        // Если выбрана конкретная аптека — передаем только её, иначе массив аптек выбранного города
                        let fapParams = '';
                        if (this.selectedPharmacyUid) {
                            fapParams = `&fap[]=${encodeURIComponent(this.selectedPharmacyUid)}`;
                        } else if (this.pharmacies.length > 0) {
                            fapParams = '&' + this.pharmacies.map(p => `fap[]=${encodeURIComponent(p.uid)}`).join('&');
                        }

                        const res = await fetch(`/api/v1/search?product_name=${encodeURIComponent(this.query)}${fapParams}`);
                        const json = await res.json();

                        this.results = json.data || [];
                        this.searched = true;
                    } catch (e) {
                        console.error('Ошибка выполнения поиска:', e);
                    } finally {
                        this.loading = false;
                    }
                }
            };
        }
    </script>
@endsection
