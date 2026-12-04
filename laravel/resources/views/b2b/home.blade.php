@extends('layouts.b2b')


@section('content')
    <main style="z-index: 2; grid-area: main / 2;" class="mt-2">
        <section id="services">
            <div class="container px-0 my-5" style="max-width: 75rem;">
                <h2 class="mainpage-text fw-semibold text-center mx-auto mb-4">Наши разработки</h2>

                <div class="row g-3">

                    <div class="col-lg-4 d-flex flex-column gap-3">
                        <div class="order-3 order-lg-1 h-100">
                            <div
                                class="card-bg-overlay d-flex flex-column h-100 p-4 border border-light border-3 rounded-4"
                                style="--bg-url: url('https://megabyteplus.ru/upload/bolni.jpg');">
                                <div
                                    class="icon-circle bg-light border rounded-circle d-flex align-items-center justify-content-center mb-3"
                                    style="width: 48px; height: 48px;">
                                    <img src="https://megabyteplus.ru/upload/aptekiicon.svg" alt="Иконка"
                                         style="width: 32px; height: 32px;">
                                </div>
                                <h3 class="text-white fw-semibold mb-3 montserrat-font">Больницам</h3>
                                <div class="mt-auto pt-3 d-flex flex-wrap gap-3 align-items-center">
                                    <a href="/services/bolnitsa/"
                                       class="text-decoration-none text-white montserrat-font">
                                        Подробнее<i class="bi bi-caret-right-fill ms-1"></i>
                                    </a>
                                    <button type="button" class="btn text-white p-0 montserrat-font">
                                        Скачать презентацию<i class="bi bi-download ms-2"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 d-flex flex-column gap-3">
                        <div class="order-2 h-100">
                            <div
                                class="card-bg-overlay d-flex flex-column h-100 p-4 border border-light border-3 rounded-4"
                                style="--bg-url: url('https://megabyteplus.ru/upload/apteki.jpg');">
                                <div
                                    class="icon-circle bg-light border rounded-circle d-flex align-items-center justify-content-center mb-3"
                                    style="width: 48px; height: 48px;">
                                    <img src="https://megabyteplus.ru/upload/bolniciicon.svg" alt="Иконка"
                                         style="width: 32px; height: 32px;">
                                </div>
                                <h3 class="text-white fw-semibold mb-3 montserrat-font">Аптекам</h3>
                                <div class="mt-auto pt-3 d-flex flex-wrap gap-3 align-items-center">
                                    <a href="/services/apteka/" class="text-decoration-none text-white montserrat-font">
                                        Подробнее<i class="bi bi-caret-right-fill ms-1"></i>
                                    </a>
                                    <button type="button" class="btn text-white p-0 montserrat-font">
                                        Скачать презентацию<i class="bi bi-download ms-2"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 d-flex flex-column gap-3">
                        <div class="order-1 order-lg-3 h-100">
                            <div
                                class="card-bg-overlay d-flex flex-column h-100 p-4 border border-light border-3 rounded-4"
                                style="--bg-url: url('https://megabyteplus.ru/upload/mobil.jpg');">
                                <div
                                    class="icon-circle bg-light border rounded-circle d-flex align-items-center justify-content-center mb-3"
                                    style="width: 48px; height: 48px;">
                                    <img src="https://megabyteplus.ru/upload/appicon.svg" alt="Иконка"
                                         style="width: 32px; height: 32px;">
                                </div>
                                <h3 class="text-white fw-semibold mb-3 montserrat-font">Приложение</h3>
                                <div class="mt-auto pt-3 d-flex flex-wrap gap-3 align-items-center">
                                    <a href="/services/mobile/" class="text-decoration-none text-white montserrat-font">
                                        Подробнее<i class="bi bi-caret-right-fill ms-1"></i>
                                    </a>
                                    <button type="button" class="btn text-white p-0 montserrat-font">
                                        Скачать презентацию<i class="bi bi-download ms-2"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 order-4">
                        <div
                            class="card-bg-overlay d-flex flex-column h-100 p-4 p-lg-5 border border-light border-3 rounded-4"
                            style="--bg-url: url('https://megabyteplus.ru/upload/minzdrav.jpg');">
                            <h3 class="text-white fw-semibold mb-2 montserrat-font col-12 col-lg-9">
                                Министерствам здравоохранения и ФОМСам
                            </h3>
                            <p class="text-white fs-5 mb-4 col-12 col-lg-9 montserrat-font">
                                Единая региональная система управления лекарственным обеспечением на платформе «Мегабайт
                                Плюс»
                            </p>
                            <div class="mt-auto d-flex flex-wrap gap-3 align-items-center">
                                <a href="#" class="text-decoration-none text-white montserrat-font">
                                    Подробнее<i class="bi bi-caret-right-fill ms-1"></i>
                                </a>
                                <button type="button" class="btn text-white p-0 montserrat-font">
                                    Скачать презентацию<i class="bi bi-download ms-2"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <section id="trust" class="my-5 px-3">
            <h2 style="max-width: 100% !important;"
                class="mainpage-text fw-semibold text-center text-wrap text-md-nowrap mx-auto mb-4">Наши интеграции и
                квалификации
            </h2>
            <div class="container px-0" style="max-width: 75rem;">
                <div class="row row-cols-md-4 justify-content-center">

                    <div class="col-lg-4 col-md-5">
                        <button data-bs-toggle="modal" data-bs-target="#chznakModal" class="btn trust-btn my-auto">
                            <img class="mx-auto trust-image"
                                 src="https://megabyteplus.ru/upload/logo-CHZ-full-yellow 2.svg"
                                 style="height: 128px;width: 100%;">
                            <span class="fs-6 trust-anim-text">Узнать подробнее »</span>
                        </button>
                    </div>

                    <div class="col-lg-5 col-md-7 d-flex flex-column justify-content-center">
                        <button data-bs-toggle="modal" data-bs-target="#rcisModal" class="btn trust-btn my-auto">
                            <img class="mx-auto trust-image" src="https://megabyteplus.ru/upload/RCIS-long_logo.svg"
                                 style="height: 128px;width: 100%;">
                            <span class="fs-6 trust-anim-text">Узнать подробнее »</span>
                        </button>
                    </div>

                    <div class="col-lg-5 col-md-7 d-flex flex-column justify-content-center">
                        <button data-bs-toggle="modal" data-bs-target="#rlsModal" class="btn trust-btn my-auto">
                            <img src="https://megabyteplus.ru/upload/RLS_logo.svg" class="mx-auto trust-image"
                                 style="height: 128px;width: 100%;">
                            <span class="fs-6 trust-anim-text">Узнать подробнее »</span>
                        </button>
                    </div>

                    <div class="col-lg-4 col-md-5 d-flex flex-column justify-content-center">
                        <button data-bs-toggle="modal" data-bs-target="#1cModal" class="btn trust-btn my-auto">
                            <img class="mx-auto trust-image" src="https://megabyteplus.ru/upload/1C_logo.svg"
                                 style="height: 128px;width: 100%;">
                            <span class="fs-6 trust-anim-text">Узнать подробнее »</span>
                        </button>
                    </div>

                </div>
            </div>

            <div class="container px-0 my-4" style="max-width: 75rem;">
                <div class="text-center mx-auto mb-5">
                    <h3 class="mainpage-text fw-semibold text-center text-wrap text-md-nowrap mx-auto">Нам доверяют</h3>
                    <p class="text-muted small mb-0 text-wrap text-md-nowrap mx-auto">Наше ПО используют крупнейшие
                        медицинские
                        центры, корпоративные сети и частные клиники</p>
                </div>
                <div class="row row-cols-2 row-cols-md-3 row-cols-lg-6 g-4 align-items-center justify-content-center">

                    <div class="col">
                        <div class="p-3 bg-light rounded-4 text-center client-logo-card">
                            <img alt="РЖД-Медицина" class="img-fluid client-logo"
                                 src="https://megabyteplus.ru/upload/clients_logo/rjd_medicina_logo.svg">
                        </div>
                    </div>
                    <div class="col">
                        <div class="p-3 bg-light rounded-4 text-center client-logo-card">
                            <img alt="Газпром" class="img-fluid client-logo"
                                 src="https://megabyteplus.ru/upload/clients_logo/gazprom_logo.svg">
                        </div>
                    </div>
                    <div class="col">
                        <div class="p-3 bg-light rounded-4 text-center client-logo-card">
                            <img alt="ФМБА России" class="img-fluid client-logo"
                                 src="https://megabyteplus.ru/upload/clients_logo/FMBA_logo.png">
                        </div>
                    </div>
                    <div class="col">
                        <div class="p-3 bg-light rounded-4 text-center client-logo-card">
                            <img alt="Центр ЭКО Эмбрио" class="img-fluid client-logo"
                                 src="https://megabyteplus.ru/upload/clients_logo/embrio_logo.svg">
                        </div>
                    </div>
                    <div class="col">
                        <div class="p-3 bg-light rounded-4 text-center client-logo-card">
                            <img alt="Медицинский центр РИТМ" class="img-fluid client-logo"
                                 src="https://megabyteplus.ru/upload/clients_logo/ritm_logo.png">
                        </div>
                    </div>
                    <div class="col">
                        <div class="p-3 bg-light rounded-4 text-center client-logo-card">
                            <img alt="СВФУ" class="img-fluid client-logo"
                                 src="https://megabyteplus.ru/upload/clients_logo/svfu_logo2.png">
                        </div>
                    </div>
                    <div class="col">
                        <div class="p-3 bg-light rounded-4 text-center client-logo-card">
                            <img class="img-fluid client-logo" alt="СитиМед"
                                 src="https://megabyteplus.ru/upload/clients_logo/citymed_logo.png">
                        </div>
                    </div>
                    <div class="col">
                        <div class="p-3 bg-light rounded-4 text-center client-logo-card">
                            <img class="img-fluid client-logo" alt="Евромед"
                                 src="https://megabyteplus.ru/upload/clients_logo/evromed_logo.svg">
                        </div>
                    </div>
                    <div class="col">
                        <div class="p-3 bg-light rounded-4 text-center client-logo-card">
                            <img class="img-fluid client-logo" alt="МСЧ157"
                                 src="https://megabyteplus.ru/upload/clients_logo/msch157_logo.jpeg">
                        </div>
                    </div>
                    <div class="col">
                        <div class="p-3 bg-light rounded-4 text-center client-logo-card">
                            <img class="img-fluid client-logo" alt="Пасифик Интернатионал"
                                 src="https://megabyteplus.ru/upload/clients_logo/pacific_logo.jpg">
                        </div>
                    </div>
                    <div class="col">
                        <div class="p-3 bg-light rounded-4 text-center client-logo-card">
                            <img class="img-fluid client-logo" alt="Нефтяник-Мед"
                                 src="https://megabyteplus.ru/upload/clients_logo/neftyanik_logo.svg">
                        </div>
                    </div>

                </div>
            </div>

            <div class="container px-0" style="max-width: 75rem;">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 mb-4">
                    <div class="text-center mx-auto mb-4">
                        <h3 class="mainpage-text fw-semibold text-center text-wrap text-md-nowrap mx-auto">Готовые
                            модули обмена
                            данными</h3>
                        <p class="text-muted small mb-0 text-wrap text-md-nowrap mx-auto">Поддерживаем автоматический
                            обмен с
                            ключевыми медицинскими и бухгалтерскими системами РФ</p>
                    </div>
                    <div class="row g-4">
                        <div class="col-md-4">
                            <div class="bg-light p-3 rounded-3 border h-100">
                <span class="d-block text-uppercase text-muted fw-bold mb-3"
                      style="font-size: 0.75rem; letter-spacing: 0.5px;">
                  Медицинские системы (МИС)
                </span>
                                <div class="d-flex flex-wrap gap-2">
                                    <span
                                        class="badge bg-white text-dark border font-weight-normal py-2 shadow">РТ МИС</span>
                                    <span class="badge bg-white text-dark border font-weight-normal py-2 shadow">МИС «Квазар»</span>
                                    <span class="badge bg-white text-dark border font-weight-normal py-2 shadow">МИС «Самсон»</span>
                                    <span class="badge bg-white text-dark border font-weight-normal py-2 shadow">МИС «Байкал»</span>
                                    <span class="badge bg-white text-dark border font-weight-normal py-2 shadow">МИС «Владивосток»</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="bg-light p-3 rounded-3 border h-100">
                <span class="d-block text-uppercase text-muted fw-bold mb-3"
                      style="font-size: 0.75rem; letter-spacing: 0.5px;">
                  МИАЦ и Госорганы
                </span>
                                <div class="d-flex flex-wrap gap-2">
                                    <span
                                        class="badge bg-white text-dark border py-2 shadow">МИАЦ Красноярского края</span>
                                    <span
                                        class="badge bg-white text-dark border py-2 shadow">МИАЦ Алтайского края</span>
                                    <span
                                        class="badge bg-white text-dark border py-2 shadow">МИАЦ Краснодарского края</span>
                                    <span class="badge bg-white text-dark border py-2 shadow">Росздравнадзор МОЛС</span>
                                    <span class="badge bg-white text-dark border py-2 shadow">ГУП «Таттехмедфарм»</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="bg-light p-3 rounded-3 border h-100">
                <span class="d-block text-uppercase text-muted fw-bold mb-3"
                      style="font-size: 0.75rem; letter-spacing: 0.5px;">
                  Бухгалтерский учет
                </span>
                                <div class="d-flex flex-wrap gap-2">
                  <span class="badge bg-white text-dark border py-2 shadow">1С:БГУ (Бухгалтерия Гос. Учреждений)
                    2.0</span>
                                    <span
                                        class="badge bg-white text-dark border py-2 shadow">1С:Бухгалтерия 8.3 Проф</span>
                                    <span class="badge bg-white text-dark border py-2 shadow">Бухгалтерия РЖД</span>
                                    <span class="badge bg-white text-dark border py-2 shadow">БГУ «Смета» (Тыва)</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row g-4">

                    <div class="col-sm-6 col-lg-3">
                        <div class="card border-0 shadow-sm rounded-4 h-100 p-3">
                            <div class="card-body">
                                <div class="display-6 fw-bold text-primary mb-2">1000+</div>
                                <h5 class="card-title fw-bold text-dark fs-6 mb-2">Больниц и ЛПУ по РФ</h5>
                                <p class="card-text text-muted small leading-normal">
                                    Нашему программному обеспечению доверяют клиники и медорганизации по всей стране.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="card border-0 shadow-sm rounded-4 h-100 p-3">
                            <div class="card-body">
                                <div class="display-6 fw-bold text-primary mb-2">14 лет</div>
                                <h5 class="card-title fw-bold text-dark fs-6 mb-2">Опыта интеграции</h5>
                                <p class="card-text text-muted small leading-normal">
                                    Уже второе десятилетие авторский коллектив развивает ПО под требования Минздрава.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="card border-0 shadow-sm rounded-4 h-100 p-3">
                            <div class="card-body">
                                <div class="display-6 fw-bold text-primary mb-2">100%</div>
                                <h5 class="card-title fw-bold text-dark fs-6 mb-2">Удаленный запуск</h5>
                                <p class="card-text text-muted small leading-normal">
                                    Полная настройка, миграция остатков из 1С и обучение персонала без выезда на объект.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="card border-0 shadow-sm rounded-4 h-100 p-3">
                            <div class="card-body">
                                <div class="display-6 fw-bold text-primary mb-2">30 сек</div>
                                <h5 class="card-title fw-bold text-dark fs-6 mb-2">Загрузка накладных</h5>
                                <p class="card-text text-muted small leading-normal">
                                    Автозагрузка документов из 1200 позиций за секунды вместо дней ручного ввода.
                                </p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <section id="clients">
            <h2 class="mainpage-text fw-semibold text-center mx-auto my-4 mt-5">Наши клиенты</h2>
            <div class="container">
                <div
                    class="card bg-light border rounded-5 shadow-sm d-flex mx-auto justify-content-center align-items-center"
                    style="max-width: 75rem !important;">
                    <iframe
                        src="https://www.google.com/maps/d/embed?mid=11vChr1P-Jcb8v3__S43CealSxzu8hn4&amp;ehbc=2E312F"
                        height="520" width="100%" class="p-3 rounded-5"></iframe>
                </div>
            </div>
        </section>

        <x-b2b.calculator :pricing="$calcPricing" :cloud-url="$price['yandexdisk_price_url'] ?? '#'"/>

        <section id="about" class="my-5 px-3">
            <div class="container px-0 my-5" style="max-width: 75rem;">
                <h2 class="mainpage-text fw-semibold text-center mx-auto my-5">Этапы внедрения программного
                    обеспечения</h2>
                <div class="row g-3 d-flex flex-column flex-lg-row">

                    <div class="col-lg-6 masonry-col-wrapper d-flex flex-column gap-3">
                        <div class="order-1">
                            <div
                                class="card-bg-overlay p-4 border border-light border-3 rounded-4 h-100 d-flex flex-column justify-content-between position-relative overflow-hidden"
                                style="--bg-url: url('https://megabyteplus.ru/upload/zapusk.png'); min-height: 280px;">

                                <div class="d-flex justify-content-between align-items-center mb-3">
                  <span
                      class="badge bg-white bg-opacity-25 text-white backdrop-blur border border-white border-opacity-25 rounded-pill px-3 py-2 montserrat-font">
                    <i class="bi bi-radar me-1"></i> Фаза исследования
                  </span>
                                    <i class="bi bi-search text-white opacity-50 fs-1"></i>
                                </div>

                                <div>
                                    <h3 class="text-white fw-semibold mb-3 montserrat-font">Анализ и подготовка</h3>
                                    <p class="text-white opacity-90 m-0 montserrat-font fs-6 lh-base"
                                       style="max-width: 90%;">
                                        Внедрение начинается с изучения рабочих процессов медицинской организации:
                                        структуры подразделений и
                                        складов,
                                        порядка учёта медикаментов, используемых документов и необходимой отчётности.
                                        Определяются рабочие места, пользователи, оборудование, а также требования к
                                        обмену данными
                                        с бухгалтерскими системами, медицинскими информационными системами (МИС) и МДЛП.
                                    </p>
                                </div>

                            </div>
                        </div>

                        <div class="order-3">
                            <div
                                class="p-4 border border-primary border-3 rounded-4 h-100 bg-white d-flex flex-column justify-content-between shadow-sm">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                  <span
                      class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3 py-2 montserrat-font">
                    <i class="bi bi-key me-1"></i> Боевой режим
                  </span>
                                    <i class="bi bi-shield-check text-primary fs-2"></i>
                                </div>
                                <div>
                                    <h4 class="text-primary fw-semibold mb-3 montserrat-font">Запуск учёта и
                                        маркировки</h4>
                                    <p class="text-secondary m-0 montserrat-font fs-6 lh-base">
                                        На этапе запуска подключаются электронная подпись и оборудование для работы с
                                        маркированными
                                        препаратами: сканеры, ТСД и регистраторы выбытия. Специалисты помогают с
                                        настройкой оборудования и
                                        консультируют пользователей по работе с ним.
                                        В систему вводятся остатки маркированных и немаркированных ЛП, выполняется
                                        сверка с витриной МДЛП и,
                                        при необходимости, фактическая инвентаризация.
                                        Проверяются основные операции: прямой и обратный акцепт, выбытие препаратов,
                                        контроль сроков годности,
                                        забракованных серий и ЛП, приостановленных в обороте.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 masonry-col-wrapper d-flex flex-column gap-3">
                        <div class="order-2">
                            <div
                                class="p-4 border border-primary border-3 rounded-4 h-100 bg-white d-flex flex-column justify-content-between shadow-sm">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                  <span
                      class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-2 montserrat-font">
                    <i class="bi bi-cpu me-1"></i> Каркас системы
                  </span>
                                    <i class="bi bi-gear-wide-connected text-primary fs-2"></i>
                                </div>
                                <div>
                                    <h4 class="text-primary fw-semibold mb-3 montserrat-font">Настройка системы</h4>
                                    <p class="text-secondary m-0 montserrat-font fs-6 lh-base">
                                        Специалисты устанавливают платформу 1С, активируют лицензии и подготавливают
                                        программу к работе:
                                        заполняют данные организации, создают склады и пользователей, настраивают
                                        справочники, документы,
                                        печатные формы и загрузку накладных.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="order-4">
                            <div
                                class="p-4 border border-dark-subtle border-3 rounded-4 h-100 bg-light d-flex flex-column justify-content-between shadow-sm">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                  <span class="badge bg-dark text-white rounded-pill px-3 py-2 montserrat-font">
                    <i class="bi bi-cloud-arrow-down me-1"></i> Интеграция
                  </span>
                                    <i class="bi bi-box-seam text-dark fs-2"></i>
                                </div>
                                <div>
                                    <h4 class="text-dark fw-semibold mb-3 montserrat-font">Загрузка остатков из ГИС МТ
                                        (МДЛП "ЧЗ")</h4>
                                    <p class="text-muted m-0 montserrat-font fs-6 lh-base">
                                        Автоматическая загрузка информации по медикаментам из имеющегося остатка в
                                        личном кабинете МДЛП
                                        «Честный Знак» для быстрого старта без ручного ввода.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="order-5">
                            <div
                                class="card-bg-overlay p-4 border border-light border-3 rounded-4 h-100 d-flex flex-column justify-content-between"
                                style="--bg-url: url('https://megabyteplus.ru/upload/empty.png'); min-height: 240px;">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                  <span
                      class="badge bg-white bg-opacity-25 text-white border border-white border-opacity-25 rounded-pill px-3 py-2 montserrat-font">
                    <i class="bi bi-infinity me-1"></i> Сопровождение
                  </span>
                                    <i class="bi bi-headset text-white opacity-75 fs-2"></i>
                                </div>
                                <div>
                                    <h4 class="text-white fw-semibold mb-3 montserrat-font">Обучение и поддержка</h4>
                                    <p class="text-white opacity-90 m-0 montserrat-font fs-6 lh-base">
                                        Сотрудники организации получают обучение работе с программой документами,
                                        отчётами, маркировкой и МДЛП
                                        . При необходимости настраивается обмен с 1С:БГУ, бухгалтерскими системами и
                                        медицинскими
                                        информационными системами.
                                        С самого начала внедрения организация получает техническую поддержку
                                        специалистов по телефону пять
                                        дней в неделю. Документы, печатные формы и отчёты могут быть адаптированы под
                                        требования учреждения.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <section id="contacts" class="py-5">
            <div class="container px-0" style="max-width: 75rem;">
                <h2 class="mainpage-text fw-semibold text-center mx-auto mb-4">Контакты и реквизиты</h2>

                <div class="row g-4">
                    <div class="col-lg-5 mb-0 mb-sm-4 mb-md-0">
                        <div class="card h-100 border-0 shadow-sm rounded-4 bg-light p-4 p-md-5">
                            <h4 class="fw-bold text-primary mb-4">ООО «Мегабайт ПЛЮС»</h4>

                            <div class="d-flex align-items-start mb-3">
                                <i class="bi bi-geo-alt-fill text-primary fs-4 me-3 mt-1"></i>
                                <div>
                                    <span class="fw-semibold d-block text-dark">Офис</span>
                                    <span class="text-muted small">670000, Республика Бурятия, г. Улан-Удэ, ул. Советская, 28, офис 113
                    (гост. "Баргузин")</span>
                                </div>
                            </div>

                            <div class="d-flex align-items-start mb-3">
                                <i class="bi bi-envelope-paper-fill text-primary fs-4 me-3 mt-1"></i>
                                <div>
                                    <span class="fw-semibold d-block text-dark">Почтовый адрес</span>
                                    <span class="text-muted small">670024, Республика Бурятия, г. Улан-Удэ, ул. Революции 1905 г., д. 104
                    "А", кв. 36</span>
                                </div>
                            </div>

                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-printer-fill text-primary fs-4 me-3"></i>
                                <div>
                                    <span class="text-muted small">Факс: </span>
                                    <a href="tel:+73012218758" class="text-dark fw-semibold text-decoration-none">8
                                        (3012) 21-87-58</a>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="col-lg-7 mb-0 mb-sm-4 mb-md-0">
                        <div class="row g-3">

                            <div class="col-md-6">
                                <div class="card border border-light shadow-sm rounded-4 p-4 h-100 transition-hover">
                                    <div class="text-muted small mb-1 fw-semibold text-uppercase">Генеральный директор
                                    </div>
                                    <div class="fw-bold mb-3 fs-5 text-dark">Самокрутов Ростислав Валериевич</div>
                                    <a href="tel:+79243927006"
                                       class="text-primary fw-bold text-decoration-none mt-auto d-inline-flex align-items-center">
                                        <i class="bi bi-telephone-fill me-2"></i> +7 (924) 392-70-06
                                    </a>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="card border border-light shadow-sm rounded-4 p-4 h-100 transition-hover">
                                    <div class="text-muted small mb-1 fw-semibold text-uppercase">Главный бухгалтер
                                    </div>
                                    <div class="fw-bold mb-3 fs-5 text-dark">Бондаренко Валентина Михайловна</div>
                                    <a href="tel:+73012632452"
                                       class="text-primary fw-bold text-decoration-none mt-auto d-inline-flex align-items-center">
                                        <i class="bi bi-telephone-fill me-2"></i> +7 (3012) 63-24-52
                                    </a>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="card border border-light shadow-sm rounded-4 p-4 h-100 transition-hover">
                                    <div class="text-muted small mb-1 fw-semibold text-uppercase">Менеджер по продажам
                                    </div>
                                    <div class="fw-bold mb-3 fs-5 text-dark">Пешков Максим <br>Георгиевич</div>
                                    <a href="tel:+79247557006"
                                       class="text-primary fw-bold text-decoration-none mt-auto d-inline-flex align-items-center">
                                        <i class="bi bi-telephone-fill me-2"></i> +7 (924) 755-70-06
                                    </a>
                                </div>
                            </div>

                            <div class="col-md-6 d-flex">
                                <div
                                    class="card border-0 bg-primary bg-opacity-10 rounded-4 p-4 h-100 w-100 d-flex justify-content-center align-items-center text-center">
                                    <i class="bi bi-chat-quote-fill text-primary display-4 mb-2"></i>
                                    <h6 class="fw-bold text-primary mb-0">Остались вопросы?<br>Напишите нам</h6>
                                    <a href="mailto:megabyteplus@yandex.ru" class="stretched-link"></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 mb-0 mb-sm-4 mb-md-0">
                        <div class="card h-100 border-0 shadow-sm rounded-4 bg-light p-4">
                            <h4 class="fw-bold text-primary">Реквизиты компании</h4>
                            <div class="d-flex align-items-center mb-4">
                                <i class="bi bi-clipboard-check-fill text-primary pe-2"></i>
                                <p class="small text-dark fst-italic m-0">нажмите на столбец, чтобы скопировать
                                    значение</p>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-borderless table-hover rounded m-0 mb-0">
                                    <tbody>
                                    <tr class="copy-row" title="Нажмите, чтобы скопировать">
                                        <td class="text-muted">ИНН / КПП</td>
                                        <td class="fw-semibold copy-target">0326480923 / 032601001</td>
                                    </tr>
                                    <tr class="copy-row" title="Нажмите, чтобы скопировать">
                                        <td class="text-muted">ОГРН</td>
                                        <td class="fw-semibold copy-target">1080327000489</td>
                                    </tr>
                                    <tr class="copy-row" title="Нажмите, чтобы скопировать">
                                        <td class="text-muted">Р/C</td>
                                        <td class="fw-semibold copy-target">40702810009160002105</td>
                                    </tr>
                                    <tr class="copy-row" title="Нажмите, чтобы скопировать">
                                        <td class="text-muted">К/C</td>
                                        <td class="fw-semibold copy-target">30101810400000000604</td>
                                    </tr>
                                    <tr class="copy-row" title="Нажмите, чтобы скопировать">
                                        <td class="text-muted">БИК</td>
                                        <td class="fw-semibold copy-target">048142604</td>
                                    </tr>
                                    <tr class="copy-row" title="Нажмите, чтобы скопировать">
                                        <td colspan="2" class="fw-semibold copy-target">БУРЯТСКОЕ ОТДЕЛЕНИЕ N8601 ПАО
                                            СБЕРБАНК, г. Улан-Удэ
                                        </td>
                                    </tr>
                                    <tr class="copy-row" title="Нажмите, чтобы скопировать">
                                        <td class="text-muted">ОКПО / ОКВЭД</td>
                                        <td class="fw-semibold copy-target">81701000 / 62.01</td>
                                    </tr>
                                    <tr class="copy-row" title="Нажмите, чтобы скопировать">
                                        <td colspan="2" class="text-muted">
                                            ОКОПФ-12300 <span class="d-none copy-target">12300</span> (по ОКОПФ
                                            028-2012)
                                        </td>
                                    </tr>
                                    <tr class="copy-row" title="Нажмите, чтобы скопировать">
                                        <td colspan="2" class="text-muted">
                                            ЭДО: СБИС <span
                                                class="fw-semibold text-dark copy-target">2BE376ac314422811e3a340005056917125</span>
                                            (только
                                            прием)
                                        </td>
                                    </tr>
                                    <tr class="copy-row" title="Нажмите, чтобы скопировать">
                                        <td colspan="2" class="text-muted">
                                            ЭДО: АО «Калуга Астрал» <span
                                                class="fw-semibold text-dark copy-target">2AE1233A9E3-1F83-4B10-9C07-8DB548B9E96E</span>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <aside style="grid-area: side; z-index: 9999;" class="toc-grid-sidebar">
        <div class="toc-sticky text-end pt-4 mt-5">
            <nav id="toc-nav" class="nav flex-column border-end me-2 pe-2">
                <p class="text-uppercase fw-bold text-muted small">На этой странице</p>
                <nav id="toc-nav" class="nav text-wrap flex-column border-end pe-3">
                    <a class="nav-link toc-item active" href="#services">Продукты</a>
                    <a class="nav-link toc-item" href="#trust">Достижения</a>
                    <a class="nav-link toc-item" href="#clients">Наши клиенты</a>
                    <a class="nav-link toc-item" href="#price">Прайс-лист</a>
                    <a class="nav-link toc-item" href="#about">Внедрение ПО</a>
                    <a class="nav-link toc-item" href="#contacts">Контакты</a>
                </nav>
            </nav>
        </div>
    </aside>
@endsection
