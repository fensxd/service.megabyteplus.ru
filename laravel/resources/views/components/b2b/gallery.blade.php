@props([
    'videos' => [],
 ])

<section id="media-gallery" class="py-5">
    <div class="container py-4">
        <div class="mb-5">
            <h2 class="mainpage-text fw-semibold text-center mx-auto">
                Галерея и видеоинструкции
            </h2>
        </div>

        <div class="mb-5">
            <h4 class="fw-bold text-primary montserrat-font mb-4">
                <i class="bi bi-play-circle-fill me-2"></i>Видеоинструкции по работе с ПО
            </h4>

            <div class="row g-4 justify-content-center">
                <div class="col-12 col-md-6">
                    <div
                        class="border rounded-4 bg-white overflow-hidden shadow-sm h-100 d-flex flex-column justify-content-between">
                        <div class="position-relative bg-dark text-center">
                            <iframe width="625" height="410"
                                    src="https://rutube.ru/play/embed/c10e761641c5b906e3db82a79f083def/"
                                    style="border: none;" allow="clipboard-write; autoplay" allowFullScreen></iframe>
                        </div>
                        <div class="p-4">
                            <h6 class="fw-bold text-primary montserrat-font mb-2">Презентация - "Учет медикаментов в
                                больницах"</h6>
                            <p class="text-secondary fs-6 mb-0">Узнайте об основном функционале, применении и
                                имплементации независимой конфигруации УМБ.</p>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div
                        class="border rounded-4 bg-white overflow-hidden shadow-sm h-100 d-flex flex-column justify-content-between">
                        <div class="position-relative bg-dark text-center">
                            <iframe width="625" height="410"
                                    src="https://rutube.ru/play/embed/4f2bb97bf580dfa8c88ed1b5fea5d6ac/"
                                    style="border: none;" allow="clipboard-write; autoplay" allowFullScreen></iframe>
                        </div>
                        <div class="p-4">
                            <h6 class="fw-bold text-primary montserrat-font mb-2">Презентация - "Учет медикаментов в
                                аптеках"</h6>
                            <p class="text-secondary fs-6 mb-0">Пошаговый разбор функционала УМА: первоначальные
                                настройки, работа с МДЛП, автоматизация рабочих мест.</p>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div
                        class="border rounded-4 bg-white overflow-hidden shadow-sm h-100 d-flex flex-column justify-content-between">
                        <div class="position-relative bg-dark text-center">
                            <iframe width="625" height="410"
                                    src="https://rutube.ru/play/embed/28f690b2f03643befbd624d2c539033e/"
                                    style="border: none;" allow="clipboard-write; autoplay" allowFullScreen></iframe>
                        </div>
                        <div class="p-4">
                            <h6 class="fw-bold text-primary montserrat-font mb-2">Презентация работы мобильного
                                приложения</h6>
                            <p class="text-secondary fs-6 mb-0">Показываем, как ФАПы необорудованные кассой ККМ могут
                                использовать наше приложение для работы с товарами</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="p-4 border rounded-4 bg-white shadow-sm visually-hidden">
            <h4 class="fw-bold text-primary montserrat-font mb-3">Презентации и текстовые руководства</h4>

            <div class="row g-3">

                <div class="col-12 col-md-6">
                    <div class="p-3 border rounded-3 bg-white d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-file-earmark-word text-primary fs-2 me-3"></i>
                            <div>
                                <h6 class="fw-bold text-primary mb-0">УМБ Руководство</h6>
                                <small class="text-secondary">Полная инструкция в формате .docx</small>
                            </div>
                        </div>
                        <a href="#" class="btn btn-sm btn-outline-primary rounded-pill px-3">Скачать</a>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="p-3 border rounded-3 bg-white d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-file-earmark-word text-primary fs-2 me-3"></i>
                            <div>
                                <h6 class="fw-bold text-primary mb-0">УМА Руководство</h6>
                                <small class="text-secondary">Полная инструкция в формате .docx</small>
                            </div>
                        </div>
                        <a href="#" class="btn btn-sm btn-outline-primary rounded-pill px-3">Скачать</a>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="p-3 border rounded-3 bg-white d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-file-earmark-word text-primary fs-2 me-3"></i>
                            <div>
                                <h6 class="fw-bold text-primary mb-0">МА Руководство</h6>
                                <small class="text-secondary">Полная инструкция в формате .docx</small>
                            </div>
                        </div>
                        <a href="#" class="btn btn-sm btn-outline-primary rounded-pill px-3">Скачать</a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
