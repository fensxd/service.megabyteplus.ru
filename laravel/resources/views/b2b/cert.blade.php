@extends('layouts.b2b')


@section('content')
	<main style="z-index: 2; grid-area: main / 2;" class="mt-2">
		
		<div class="my-5">
			<h1 class="mainpage-text fw-semibold text-center mx-auto">
				Сертификаты и юридическая документация
			</h1>
			<p class="text-secondary fs-5 montserrat-font text-center mx-auto mt-2 col-12 col-lg-8">
				Наше программное обеспечение полностью соответствуют законодательству РФ, внесено в Реестр отечественного ПО и
				сертифицировано 1С.
			</p>
		</div>
		
		<div class="p-4 border border-primary border-2 rounded-4 bg-white shadow-sm mb-5">
			<div class="row align-items-center g-4">
				<div class="col-12 col-lg-8">
              <span
		              class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-2 montserrat-font mb-2">
                <i class="bi bi-shield-check me-1"></i> Официальный реестр
              </span>
					<h3 class="fw-bold text-primary montserrat-font mb-2">Включено в Реестр отечественного ПО</h3>
					<p class="text-secondary montserrat-font fs-6 mb-0">
						Программные продукты компании ООО «Мегабайт Плюс» внесены в Единый реестр российских программ для ЭВМ и БД
						(Приказ Минкомсвязи РФ № 13499).
					</p>
				</div>
				<div class="col-12 col-lg-4 text-lg-end">
					<a href="https://reestr.digital.gov.ru/reestr/305787/?PRINT=Y&sessid=2097120541ae968f193f74316aa9a3d0&timestamp=1789641484139"
					   class="btn btn-outline-primary fw-bold px-4 py-3 rounded-3 montserrat-font" target="_blank">
						<i class="bi bi-file-earmark-pdf me-2"></i> Выписка из реестра (.pdf)
					</a>
				</div>
			</div>
		</div>
		
		<section id="rcis" class="py-5">
			<div class="container">
				
				<div class="row my-3 align-items-stretch g-3">
					<div class="col-12 col-lg-4">
						<div
								class="p-4 border rounded-4 bg-white h-75 shadow-sm d-flex flex-column justify-content-between text-center">
							<div>
								<div class="bg-primary-subtle text-primary rounded-3 p-3 fs-2 d-inline-flex mb-3">
									<i class="bi bi-file-earmark-check-fill"></i>
								</div>
								<h5 class="fw-bold text-primary montserrat-font mb-2">Сертификация РЦИС</h5>
								<p class="text-secondary fs-6 montserrat-font mb-3">
									Наши интеллектуальные права на результат творческой деятельности защищены блокчейн-сетью РЦИС.РФ
								</p>
							</div>
							<div>
								<a href="https://megabyteplus.ru/upload/rcis_bolnitsa_combined.png"
								   class="btn btn-sm w-100 btn-light text-primary border fw-semibold rounded-2 mt-2" download>
									<i class="bi bi-file-earmark-arrow-down me-1"></i> Сертификат УМБ
								</a>
								<a href="https://megabyteplus.ru/upload/rcis_apteki_combined.png"
								   class="btn btn-sm w-100  btn-light text-primary border fw-semibold rounded-2 mt-2" download>
									<i class="bi bi-file-earmark-arrow-down me-1"></i> Сертификат УМА
								</a>
								<a href="https://megabyteplus.ru/upload/rcis_mobile_combined.png"
								   class="btn btn-sm w-100 btn-light text-primary border fw-semibold rounded-2 mt-2" download>
									<i class="bi bi-file-earmark-arrow-down me-1"></i> Сертификат МА
								</a>
							</div>
						</div>
					</div>
					
					<div class="col-12 col-lg-8 min-w-0">
						<div
								class="browser-mockup h-100 d-flex flex-column justify-content-center border border-3 rounded-4 border-primary p-1 z-2">
							<div class="f-carousel w-100" id="rcisCarousel">
								<div class="f-carousel__slide" data-fancybox="gallery"
								     data-src="https://megabyteplus.ru/upload/rcis_bolnitsa_combined.png"
								     data-thumb-src="https://megabyteplus.ru/upload/rcis_bolnitsa_combined.png">
									<img data-lazy-src="https://megabyteplus.ru/upload/rcis_bolnitsa_combined.png"
									     class="img-fluid rounded-3" width="1280" height="960" alt="Скриншот 1">
								</div>
								<div class="f-carousel__slide" data-fancybox="gallery"
								     data-src="https://megabyteplus.ru/upload/rcis_apteki_combined.png"
								     data-thumb-src="https://megabyteplus.ru/upload/rcis_apteki_combined.png">
									<img data-lazy-src="https://megabyteplus.ru/upload/rcis_apteki_combined.png"
									     class="img-fluid rounded-3" width="1280" height="960" alt="Скриншот 2">
								</div>
								<div class="f-carousel__slide" data-fancybox="gallery"
								     data-src="https://megabyteplus.ru/upload/rcis_mobile_combined.png"
								     data-thumb-src="https://megabyteplus.ru/upload/rcis_mobile_combined.png">
									<img data-lazy-src="https://megabyteplus.ru/upload/rcis_mobile_combined.png"
									     class="img-fluid rounded-3" width="1280" height="960" alt="Скриншот 3">
								</div>
							</div>
						</div>
					</div>
				</div>
			
			</div>
		</section>
		
		<section id="patent" class="py-5">
			<div class="container">
				
				<div class="row my-3 align-items-stretch g-3">
					<div class="col-12 col-lg-4">
						<div
								class="p-4 border rounded-4 bg-white h-75 shadow-sm d-flex flex-column justify-content-between text-center">
							<div>
								<div class="bg-info-subtle text-info rounded-3 p-3 fs-2 d-inline-flex mb-3">
									<i class="bi bi-award-fill"></i>
								</div>
								<h5 class="fw-bold text-primary montserrat-font mb-2">Патент на разработку</h5>
								<p class="text-secondary fs-6 montserrat-font mb-3">
									Свидетельства о государственной регистрации програм для ЭВМ в Роспатенте.
								</p>
							</div>
							<div>
								<a href="https://megabyteplus.ru/upload/patent_bolnitsa_combined.png"
								   class="btn btn-sm w-100 btn-light text-primary border fw-semibold rounded-2 mt-2" download>
									<i class="bi bi-file-earmark-arrow-down me-1"></i> Патент УМБ-Маркировка
								</a>
								<a href="https://megabyteplus.ru/upload/patent_apteki_combined.png"
								   class="btn btn-sm w-100  btn-light text-primary border fw-semibold rounded-2 mt-2" download>
									<i class="bi bi-file-earmark-arrow-down me-1"></i> Патент УМА-Маркировка
								</a>
								<a href="https://megabyteplus.ru/upload/patent_mobile_combined.png"
								   class="btn btn-sm w-100 btn-light text-primary border fw-semibold rounded-2 mt-2" download>
									<i class="bi bi-file-earmark-arrow-down me-1"></i> Патент МА-Маркировка
								</a>
								<a data-bs-toggle="collapse" href="#patentCollapse" role="button" aria-expanded="false"
								   aria-controls="patentCollapse" style=""
								   class="btn text-dark text-decoration-underline my-2 collapsed">
									Архивные разработки<i class="bi bi-caret-down"></i>
								</a>
								<div class="collapse" id="patentCollapse">
									<div class="card card-body">
										<a href="https://megabyteplus.ru/upload/iblock/ef1/coreqi2k6kllydd4z5zd8skors99q8oh/44fda49175d339f0d4de14dfeefd5b7e.jpg"
										   class="btn btn-sm w-100 btn-light text-secondary border fw-semibold rounded-2 mt-2" download>
											<i class="bi bi-file-earmark-arrow-down me-1"></i> Патент УМБ 1.0
										</a>
										<a href="https://megabyteplus.ru/upload/iblock/c50/7cw3lnvkiswn90cdh9ufy2ux5gr5kzdv/1%2052.png"
										   class="btn btn-sm w-100 btn-light text-secondary border fw-semibold rounded-2 mt-2" download>
											<i class="bi bi-file-earmark-arrow-down me-1"></i> Патент УМА 1.0
										</a>
										<a href="https://megabyteplus.ru/upload/iblock/f1e/5raorb6vg5od6m3eevsz6f8m2btph60s/0b6d00d2f00914d21bddd00eb00d8e2a.jpg"
										   class="btn btn-sm w-100 btn-light text-secondary border fw-semibold rounded-2 mt-2" download>
											<i class="bi bi-file-earmark-arrow-down me-1"></i> Патент Прог. комплекс ЕГСФИ
										</a>
										<a href="https://megabyteplus.ru/upload/iblock/eba/b98g0ou9zj1ejnv2vlqdqqvps7c19nnp/3a5d99eb38948f57d9e6838312f546b1.jpg"
										   class="btn btn-sm w-100 btn-light text-secondary border fw-semibold rounded-2 mt-2" download>
											<i class="bi bi-file-earmark-arrow-down me-1"></i> Патент Электронная карта пациента ЛПУ
										</a>
									</div>
								</div>
							</div>
						</div>
					</div>
					
					<div class="col-12 col-lg-8 min-w-0">
						<div
								class="browser-mockup h-100 d-flex flex-column justify-content-center border border-3 rounded-4 border-primary p-1 z-2">
							<div class="f-carousel w-100" id="patentCarousel">
								<div class="f-carousel__slide" data-fancybox="gallery"
								     data-src="https://megabyteplus.ru/upload/patent_bolnitsa_combined.png"
								     data-thumb-src="https://megabyteplus.ru/upload/patent_bolnitsa_combined.png">
									<img data-lazy-src="https://megabyteplus.ru/upload/patent_bolnitsa_combined.png"
									     class="img-fluid rounded-3" width="1280" height="960" alt="Скриншот 1">
								</div>
								<div class="f-carousel__slide" data-fancybox="gallery"
								     data-src="https://megabyteplus.ru/upload/patent_apteki_combined.png"
								     data-thumb-src="https://megabyteplus.ru/upload/patent_apteki_combined.png">
									<img data-lazy-src="https://megabyteplus.ru/upload/patent_apteki_combined.png"
									     class="img-fluid rounded-3" width="1280" height="960" alt="Скриншот 2">
								</div>
								<div class="f-carousel__slide" data-fancybox="gallery"
								     data-src="https://megabyteplus.ru/upload/patent_mobile_combined.png"
								     data-thumb-src="https://megabyteplus.ru/upload/patent_mobile_combined.png">
									<img data-lazy-src="https://megabyteplus.ru/upload/patent_mobile_combined.png"
									     class="img-fluid rounded-3" width="1280" height="960" alt="Скриншот 3">
								</div>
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
					<a class="nav-link toc-item" href="#rcis">РЦИС</a>
					<a class="nav-link toc-item" href="#patent">Патенты</a>
				</nav>
			</nav>
		</div>
	</aside>
@endsection