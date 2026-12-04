@extends('layouts.b2b')


@section('content')
    <main style="z-index: 2; grid-area: main / 2;" class="mt-2">
        <section id="price-list" class="py-5">
            <div class="mb-5">
                <h2 class="mainpage-text fw-semibold text-center mx-auto">
                    Стоимость ПО, лицензий и торгового оборудования
                </h2>
            </div>

            <div class="container py-4">
                <div
                    class="p-4 p-lg-5 bg-primary text-white rounded-4 shadow mb-5 d-flex flex-column flex-lg-row align-items-center justify-content-between gap-4">
                    <div>
                        <span class="badge bg-white text-primary rounded-pill px-3 py-2 montserrat-font mb-2">Актуальный
                            документ</span>
                        <h3 class="fw-bold montserrat-font mb-2">Скачать полный прайс-лист из облака</h3>
                        <p class="montserrat-font mb-0 opacity-75">
                            Всегда свежая редакция цен на лицензии, модули расширения и тарифы сопровождения.
                        </p>
                    </div>
                    <a href="{{ $price['yandexdisk_price_url'] ?? '#' }}" target="_blank"
                        class="btn btn-light text-primary fw-bold px-4 py-3 rounded-3 montserrat-font flex-shrink-0 text-decoration-none shadow-sm">
                        <i class="bi bi-cloud-arrow-down-fill me-2"></i> Открыть прайс в Облаке
                    </a>
                </div>
            </div>

            <div class="container px-4">
                <div
                    class="p-4 p-lg-5 text-dark border border-3 border-primary rounded-4 shadow mb-5 d-flex flex-column flex-lg-row align-items-center justify-content-between gap-4">
                    <div>
                        <h3 class="montserrat-font mb-2">Прайс-лист: Учет медикаментов в <span
                                class="fw-bold">больницах</span></h3>
                        <p class="montserrat-font mb-0 opacity-75">
                            Последнее обновление: {{ $price['umb_price_update_date'] ?? '—' }}
                        </p>
                    </div>
                    <a href="{{ $price['umb_price_url'] ?? '#' }}" target="_blank"
                        class="btn btn-light text-primary fw-bold px-4 py-3 rounded-3 montserrat-font flex-shrink-0 text-decoration-none shadow-sm">
                        <i class="bi bi-arrow-down me-2"></i>Скачать
                    </a>
                </div>
            </div>

            <div class="container px-4">
                <div
                    class="p-4 p-lg-5 text-dark border border-3 border-primary rounded-4 shadow d-flex flex-column flex-lg-row align-items-center justify-content-between gap-4">
                    <div>
                        <h3 class="montserrat-font mb-2">Прайс-лист: Учет медикаментов в <span
                                class="fw-bold">аптеках</span></h3>
                        <p class="montserrat-font mb-0 opacity-75">
                            Последнее обновление: {{ $price['uma_price_update_date'] ?? '—' }}
                        </p>
                    </div>
                    <a href="{{ $price['uma_price_url'] ?? '#' }}" target="_blank"
                        class="btn btn-light text-primary fw-bold px-4 py-3 rounded-3 montserrat-font flex-shrink-0 text-decoration-none shadow-sm">
                        <i class="bi bi-arrow-down me-2"></i>Скачать
                    </a>
                </div>
            </div>

            @if (!empty($price['umb_price_future_url']) || !empty($price['uma_price_future_url']))
                <div class="border border-secondary my-5"></div>
            @endif

            @if (!empty($price['umb_price_future_url']))
                <div class="container px-4">
                    <div class="p-4 p-lg-5 text-dark border border-3 border-primary rounded-4 shadow mb-5 d-flex flex-column flex-lg-row align-items-center justify-content-between gap-4"
                        style="border-style: dashed !important;">
                        <div>
                            <h3 class="montserrat-font mb-2">Прайс-лист: Учет медикаментов в <span
                                    class="fw-bold">больницах</span> 2027
                            </h3>
                            <p class="montserrat-font mb-0 opacity-75">Действует с: 01.01.2027</p>
                        </div>
                        <a href="{{ $price['umb_price_future_url'] }}" target="_blank"
                            class="btn btn-light text-primary fw-bold px-4 py-3 rounded-3 montserrat-font flex-shrink-0 text-decoration-none shadow-sm">
                            <i class="bi bi-arrow-down me-2"></i>Скачать
                        </a>
                    </div>
                </div>
            @endif

            @if (!empty($price['uma_price_future_url']))
                <div class="container px-4">
                    <div class="p-4 p-lg-5 text-dark border border-3 border-primary rounded-4 shadow mb-5 d-flex flex-column flex-lg-row align-items-center justify-content-between gap-4"
                        style="border-style: dashed !important;">
                        <div>
                            <h3 class="montserrat-font mb-2">Прайс-лист: Учет медикаментов в <span
                                    class="fw-bold">аптеках</span> 2027
                            </h3>
                            <p class="montserrat-font mb-0 opacity-75">Действует с: 01.01.2027</p>
                        </div>
                        <a href="{{ $price['uma_price_future_url'] }}" target="_blank"
                            class="btn btn-light text-primary fw-bold px-4 py-3 rounded-3 montserrat-font flex-shrink-0 text-decoration-none shadow-sm">
                            <i class="bi bi-arrow-down me-2"></i>Скачать
                        </a>
                    </div>
                </div>
            @endif
        </section>

        <x-b2b.calculator :pricing="$calcPricing" :cloud-url="$price['yandexdisk_price_url'] ?? '#'" />
    </main>
@endsection
