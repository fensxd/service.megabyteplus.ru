@props([
    'pricing' => [],
    'cloudUrl' => '#',
])

<section id="price" class="py-5"
         x-data="pricingCalculator"
         x-init="@if(!empty($pricing))  $store.calc.initDynamicPricing( @js($pricing) );  @endif">
    <div class="container py-4" style="max-width: 75rem !important;">
        <h2 class="mainpage-text fw-semibold text-center mx-auto">Калькулятор тарифов</h2>
        <div class="small text-black-50 text-center mb-4">цены действительны до конца 2026</div>
        <div class="row justify-content-center">
            <div class="col">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="row g-0">

                        <div class="col col-md-6 col-lg-7 p-4 p-lg-5 bg-white d-flex flex-column">
                            <h5 class="fw-bold mb-4">Параметры лицензии</h5>

                            <div class="mb-4">
                                <label class="form-label fw-semibold text-muted small text-uppercase">1. Программный
                                    продукт</label>
                                <div class="d-flex gap-2">
                                    <input type="radio" class="btn-check" name="software" id="soft-bolnitsa"
                                           value="bolnitsa"
                                           x-model="$store.calc.appType" @change="$store.calc.tier = 't1'">
                                    <label class="btn btn-outline-primary rounded-3 flex-fill py-2 fw-semibold"
                                           for="soft-bolnitsa">Учет в Больницах</label>
                                    <input type="radio" class="btn-check" name="software" id="soft-apteka"
                                           value="apteka"
                                           x-model="$store.calc.appType" @change="$store.calc.tier = 't1'">
                                    <label class="btn btn-outline-primary rounded-3 flex-fill py-2 fw-semibold"
                                           for="soft-apteka">Учет в Аптеках</label>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold text-muted small text-uppercase">2. Объем
                                    сети</label>
                                <select class="form-select form-select-lg rounded-3 border-2 focus-ring"
                                        x-model="$store.calc.tier">
                                    <template x-for="(data, key) in $store.calc.currentTiers" :key="key">
                                        <option :value="key" x-text="data.points"></option>
                                    </template>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold text-muted small text-uppercase">3. Дополнительное
                                    ПО 1С</label>
                                <div class="mb-3 p-3 border rounded-3 bg-light">
                                    <div
                                        class="form-check form-switch fs-6 fw-semibold d-flex justify-content-between align-items-center ps-0 mb-1">
                                        <label style="cursor: pointer;"
                                               class="form-check-label text-dark d-flex align-items-center text-start"
                                               for="1CPlatformSwitch">
                                            1С:Предприятие 8.3. Технологическая поставка
                                        </label>
                                        <input class="form-check-input fs-4 m-0" type="checkbox" role="switch"
                                               style="cursor: pointer;" id="1CPlatformSwitch"
                                               x-model="$store.calc.isPlatform">
                                    </div>
                                    <div x-show="$store.calc.isPlatform" x-collapse>
                                        <div class="ms-auto fw-bold text-primary fs-5">20 100 ₽</div>
                                    </div>
                                </div>

                                <div class="p-3 border rounded-3 bg-light">
                                    <div
                                        class="form-check form-switch fs-6 fw-semibold d-flex justify-content-between align-items-center ps-0 mb-2">
                                        <label style="cursor: pointer;"
                                               class="form-check-label text-dark d-flex align-items-center text-start"
                                               for="1CLicenseSwitch">
                                            Клиентские лицензии 1С:Предприятие 8 ПРОФ
                                        </label>
                                        <input class="form-check-input fs-4 m-0" type="checkbox" role="switch"
                                               style="cursor: pointer;" id="1CLicenseSwitch"
                                               x-model="$store.calc.isLicenses">
                                    </div>
                                    <div x-show="$store.calc.isLicenses" x-collapse>

                                        <div class="d-flex justify-content-between align-items-end mb-3">
                                            <div class="me-auto fw-bold text-primary fs-5"
                                                 x-text="$store.calc.formatPrice($store.calc.totalLicensePrice) + ' ₽'"></div>
                                            <div>
                                                <span class="small">Пакет на:</span>
                                                <output class="fw-semibold fs-6 ms-1"
                                                        x-text="$store.calc.seats + ' раб. мест'"></output>
                                            </div>
                                        </div>

                                        <div class="position-relative pb-4">
                                            <div class="badge bg-primary position-absolute translate-middle-x"
                                                 style="top: -35px; transition: left 0.1s ease-out; width: 30px;"
                                                 :style="`left: calc(${$store.calc.thumbPosition}% + (${8 - $store.calc.thumbPosition * 0.16}px)); width: 30px;`"
                                                 x-text="$store.calc.seats">
                                            </div>
                                            <input type="range" class="rs-range form-range"
                                                   min="1" max="50" step="1"
                                                   x-model.number="$store.calc.seats">
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div class="mt-auto pt-3">
                                <div
                                    class="form-check form-switch form-check-reverse fs-4 d-flex justify-content-between align-items-center ps-0 pe-md-0">
                                    <label
                                        class="form-check-label fw-bold text-dark d-flex align-items-center text-start"
                                        for="annualSwitch" style="cursor: pointer;">
                                        Годовая подписка
                                        <span
                                            class="badge fw-bold bg-warning ms-2 me-md-2 me-lg-0 shadow-sm">-15%</span>
                                    </label>
                                    <input class="form-check-input fs-4 m-0" type="checkbox" role="switch"
                                           id="annualSwitch"
                                           x-model="$store.calc.isAnnual" style="cursor: pointer;" checked>
                                </div>
                                <p class="text-muted small mt-1 mb-0">При предоплате за 12 месяцев вы получите
                                    скидку</p>
                            </div>

                            <div class="mt-4 pt-4 border-top">
                                <p class="small text-muted mb-2">Дополнительные материалы</p>
                                <div class="d-flex flex-wrap gap-2">
                                    <a href="#" class="btn btn-sm btn-light border fw-semibold"><i
                                            class="bi bi-file-earmark-pdf text-danger me-2"></i>Полный прайс-лист</a>
                                    <a href="#" class="btn btn-sm btn-light border fw-semibold"><i
                                            class="bi bi-download text-primary me-2"></i>Скачать конфигурацию</a>
                                </div>
                            </div>
                        </div>

                        <div
                            class="col col-md-6 col-lg-5 bg-primary text-white p-4 p-lg-5 d-flex flex-column position-relative">
                            <span x-text="$store.calc.currentData.name"
                                  class="badge bg-white text-primary fw-bold fs-4 align-self-start text-wrap"></span>
                            <span x-show="$store.calc.isAnnual" class="fst-italic text-white-75">— с предоплатой за 12 мес.</span>

                            <div class="my-0 my-md-3" style="min-height: 120px;">
                                <div x-show="$store.calc.isAnnual" x-collapse>
                                    <span x-text="$store.calc.formatPrice($store.calc.currentData.price) + ' ₽'"
                                          class="fs-5 opacity-75 fs-5 red-wave-decoration"></span>
                                    <span class="badge bg-warning fs-5 ms-2 fw-bold shadow-sm">Выгода <span
                                            x-text="$store.calc.formatPrice($store.calc.currentData.price * 0.15 * 12)"></span> ₽</span>
                                </div>
                                <div class="d-flex align-items-baseline gap-1 mt-1">
                                    <span class="display-5 fw-bold"
                                          x-text="$store.calc.formatPrice($store.calc.displayedPrice)"></span>
                                    <span class="fs-5 fw-semibold"> ₽</span>
                                </div>
                                <div class="text-white-50 small mt-1">абонентская плата в месяц</div>
                            </div>

                            <div class="mt-auto border-top border-white border-opacity-25 pt-4 mb-4">
                                <p class="text-white-50 small mb-2 text-uppercase fw-semibold">К оплате по первому
                                    счету:</p>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="small text-white-50"
                                          x-text="$store.calc.isAnnual ? 'Подписка (12 мес.)' : 'Подписка (1 мес.)'"></span>
                                    <span class="fw-semibold"
                                          x-text="$store.calc.formatPrice($store.calc.displayedSubTotal) + ' ₽'"></span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-2"
                                     x-show="$store.calc.isPlatform" x-collapse>
                                    <span class="small text-white-50">Технологическая платформа</span>
                                    <span class="fw-semibold"> 20 100 ₽</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-3"
                                     x-show="$store.calc.targetOneTimeTotal > 20101" x-collapse>
                                    <span class="small text-white-50">Клиентские лицензии 1С</span>
                                    <span class="fw-semibold"
                                          x-text="$store.calc.formatPrice($store.calc.displayedOneTimeTotal) + ' ₽'"></span>
                                </div>

                                <div>
                                    <a class="collapsed text-white-50 small" data-bs-target="#collapseFinal"
                                       data-bs-toggle="collapse" aria-expanded="false" aria-controls="collapseExample">Итоговая
                                        цена<i class="ps-3 bi bi-caret-down-fill"></i></a>
                                    <div class="collapse" id="collapseFinal">
                                        <div class="display-6 fw-bold text-warning"
                                             x-text="$store.calc.formatPrice($store.calc.displayedGrandTotal) + ' ₽'"></div>
                                    </div>
                                </div>
                            </div>

                            <ul class="list-unstyled d-flex flex-column gap-3 mb-4 fs-6 flex-grow-1">
                                <li class="d-flex align-items-start">
                                    <i class="bi bi-clock-history fs-5 me-3 text-info"></i>
                                    <div>
                                        <strong>Индивидуальные доработки:</strong><br>
                                        <span class="text-white-75"
                                              x-text="'До ' + $store.calc.currentData.hours + ' часов включено'"></span>
                                    </div>
                                </li>
                                <li class="d-flex align-items-start">
                                    <i class="bi bi-cloud-arrow-down fs-5 me-3 text-info"></i>
                                    <div>
                                        <strong>Обновление баз данных:</strong><br>
                                        <span class="text-white-75" x-text="$store.calc.currentData.updates"></span>
                                    </div>
                                </li>
                                <li class="d-flex align-items-center">
                                    <i class="bi bi-check2-circle fs-5 me-3 text-info"></i>
                                    <span>Ежемесячное обновление ПО</span>
                                </li>
                                <li class="d-flex align-items-center">
                                    <i class="bi bi-check2-circle fs-5 me-3 text-info"></i>
                                    <span>Консультации специалистов</span>
                                </li>
                                <li class="d-flex align-items-center">
                                    <i class="bi bi-phone fs-5 me-3 text-info"></i>
                                    <span>Мобильная аптека — <strong class="text-warning">Бесплатно</strong></span>
                                </li>
                            </ul>

                            <button class="btn btn-light btn-lg w-100 fw-bold text-primary mt-auto shadow-sm"
                                    @click="openLeadModalWithTariff({
                        title: $store.calc.currentData.name,
                        price: $store.calc.formatPrice($store.calc.displayedGrandTotal),
                        terms: $store.calc.currentData.points,
                        annual: $store.calc.isAnnual,
                        appType: $store.calc.appType,
                        platform: $store.calc.isPlatform,
                        seats: $store.calc.seats
                      })">
                                Оставить заявку
                            </button>

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
