<div class="modal fade" id="leadModal" tabindex="-1" aria-labelledby="leadModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 overflow-hidden shadow-lg">
            <div class="modal-body p-0">
                <div class="row g-0">

                    <div class="col-lg-5 bg-primary text-white p-4 p-md-5 d-flex flex-column justify-content-between">
                        <div>
                            <h4 class="fw-bold mb-3">Наши контакты</h4>
                            <p class="small text-white-50 mb-4">Выберите удобный способ или оставьте заявку — мы
                                перезвоним Вам
                                самостоятельно.</p>

                            <div class="d-flex flex-column gap-3 mb-4">
                                <a href="tel:+79243927006"
                                   class="text-white d-flex align-items-center gap-3 text-decoration-none">
                                    <i class="bi bi-telephone-fill"></i>
                                    <span class="fw-semibold">8 (924) 392-70-06<br><span
                                            class="fst-italic text-decoration-none fs-6 ps-2">— Ген. директор</span></span>
                                </a>
                                <a href="tel:+79247557006"
                                   class="text-white d-flex align-items-center gap-3 text-decoration-none">
                                    <i class="bi bi-telephone-fill"></i>
                                    <span class="fw-semibold">8 (924) 755-70-06<br><span
                                            class="fst-italic text-decoration-none fs-6 ps-2">— Менеджер продаж</span></span>
                                </a>
                                <a href="tel:+73012218757" target="_blank"
                                   class="text-white text-decoration-none d-flex align-items-center gap-3">
                                    <i class="bi bi-printer-fill fs-5"></i>
                                    <span class="fw-semibold">8 (3012) 21-87-57<br><span
                                            class="fst-italic small ps-2">— факс</span></span>
                                </a>
                                <a href="mailto:megabyteplus@yandex.ru"
                                   class="text-white text-decoration-none d-flex align-items-center gap-3">
                                    <i class="bi bi-envelope-fill fs-5"></i>
                                    <span>megabyteplus@yandex.ru</span>
                                </a>
                            </div>
                        </div>

                        <div class="pt-3 border-top border-white-50 small text-white-50">
                            <i class="bi bi-clock me-1"></i> Пн–Пт: с 03:00 до 17:00 (МСК)
                        </div>
                    </div>

                    <div class="col-lg-7 p-4 p-md-5 bg-white position-relative">
                        <button type="button" class="btn-close position-absolute top-0 end-0 m-3"
                                data-bs-dismiss="modal"
                                aria-label="Close"></button>

                        <h4 class="fw-bold text-dark mb-1">Заявка на подключение</h4>
                        <p class="text-muted small mb-4">Заполните данные для оформления договора или консультации</p>

                        <div id="tariffSummaryCard" class="bg-light border rounded-3 p-3 mb-4 d-none">
                            <div class="d-flex justify-content-between align-items-start mb-1">
                                <span class="badge bg-primary-subtle text-primary fw-semibold px-2 py-1">Выбранный расчет</span>
                                <span id="summaryPrice" class="fw-bold text-primary fs-5">0 ₽</span>
                            </div>
                            <div class="fw-bold text-dark">
                                <span id="summaryTitle"></span>
                                <span id="annualPrice" class="d-none small fst-italic fw-normal text-primary ps-2">с предоплатой</span>
                            </div>
                            <div id="summaryDetails" class="small text-muted mt-1"></div>
                        </div>

                        <form id="leadModalForm" class="needs-validation" novalidate>
                            <!--<input type="hidden" name="company" id="companyName" value="">-->
                            <input type="hidden" name="company_inn" id="companyINN" value="">
                            <input type="hidden" name="company_kpp" id="companyKPP" value="">
                            <input type="hidden" name="company_address" id="companyAddress" value="">

                            <!--<input type="hidden" name="name" id="clientName" value="">-->
                            <!--<input type="hidden" name="phone" id="clientPhone" value="">-->
                            <input type="hidden" name="from_calculator" id="inputFromCalculator" value="0">
                            <input type="hidden" name="app_type" id="inputAppType" value="">

                            <input type="hidden" name="tariff_name" id="inputTariffName" value="">
                            <input type="hidden" name="tariff_terms" id="inputTariffTerms" value="">
                            <input type="hidden" name="tariff_price" id="inputTariffPrice" value="">
                            <input type="hidden" name="is_annual" id="inputIsAnnual" value="0">

                            <input type="hidden" name="has_platform" id="inputHasPlatform" value="0">
                            <input type="hidden" name="licenses_seats" id="inputLicenseSeats" value="0">

                            <div class="mb-3 position-relative">
                                <label for="clientCompany" class="form-label small fw-semibold text-secondary">Организация
                                    или
                                    ИНН</label>
                                <input type="text"
                                       class="form-control form-control-lg fs-6"
                                       id="clientCompany"
                                       name="company"
                                       autocomplete="off"
                                       required>
                                <div class="invalid-feedback">Укажите ИНН или выберите организацию из списка</div>
                            </div>

                            <div class="mb-3">
                                <label for="clientName" class="form-label small fw-semibold text-secondary">Ваше
                                    имя</label>
                                <input type="text"
                                       class="form-control form-control-lg fs-6"
                                       id="clientName"
                                       name="name"
                                       required>
                                <div class="invalid-feedback">
                                    Пожалуйста, введите имя контактного лица
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="clientPhone" class="form-label small fw-semibold text-secondary">Номер
                                    телефона</label>
                                <input type="tel"
                                       class="form-control"
                                       id="clientPhone"
                                       name="phone"
                                       placeholder="+7 (___) ___-__-__"
                                       pattern="^\+7 \(\d{3}\) \d{3}-\d{2}-\d{2}$"
                                       required>
                                <div class="invalid-feedback">Введите корректный номер телефона</div>
                            </div>

                            <button type="submit" class="btn btn-primary btn-lg w-100 fw-semibold mt-2 shadow-sm">
                                Отправить заявку
                            </button>

                            <div class="text-center mt-3">
                                <span class="text-muted extra-small" style="font-size: 0.75rem;">Нажимая кнопку, вы соглашаетесь на обработку персональных данных</span>
                            </div>
                        </form>

                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
