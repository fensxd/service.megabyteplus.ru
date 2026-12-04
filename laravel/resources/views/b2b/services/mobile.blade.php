@extends('layouts.b2b')


@section('content')
	
	<main style="z-index: 2; grid-area: main / 2;" class="mt-2">
		<section id="hero" class="py-5">
			<div class="container py-4" style="max-width: 75rem !important;">
				<div class="d-flex flex-column flex-nowrap text-center align-items-center">
					<h2 class="fw-bold display-5 mb-3">Мобильная аптека для ФАП</h2>
					<p class="lead text-secondary mb-4 montserrat-font">Приложение для смартфонов и планшетов, разработанное на
						платформе 1С:Предприятие 8. Автоматизирует учет медицинских товаров в фельдшерско-акушерских пунктах, не
						оборудованных кассой ККМ.</p>
					<div class="d-flex gap-3">
						<a href="#download" class="btn btn-primary btn-lg rounded-pill px-4 shadow-sm">
							<i class="bi bi-download me-2"></i>Скачать приложение
						</a>
						<div class="d-flex align-items-center px-3 py-2 border border-info rounded-pill">
							<i class="bi bi-check-circle-fill text-success me-2 fs-5"></i>
							<span class="fw-semibold text-dark">Бесплатно для пользователей наших ПО</span>
						</div>
					</div>
				</div>
				
				<div class="d-flex border border-3 rounded-4 align-self-center justify-content-center mx-auto my-4 w-auto"
				     style="max-width: 380px;">
					<div class="f-carousel" id="mobileCarousel">
						<div class="f-carousel__slide" data-fancybox="gallery"
						     data-src="https://megabyteplus.ru/upload/screens/ma_screen1.jpg"
						     data-thumb-src="https://megabyteplus.ru/upload/screens/ma_screen1.jpg">
							<img data-lazy-src="https://megabyteplus.ru/upload/screens/ma_screen1.jpg" class="img-fluid rounded-3"
							     width="480" height="800" alt="Скриншот 1">
						</div>
						<div class="f-carousel__slide" data-fancybox="gallery"
						     data-src="https://megabyteplus.ru/upload/screens/ma_screen2.jpg"
						     data-thumb-src="https://megabyteplus.ru/upload/screens/ma_screen2.jpg">
							<img data-lazy-src="https://megabyteplus.ru/upload/screens/ma_screen2.jpg" class="img-fluid rounded-3"
							     width="480" height="800" alt="Скриншот 2">
						</div>
						<div class="f-carousel__slide" data-fancybox="gallery"
						     data-src="https://megabyteplus.ru/upload/screens/ma_screen3.jpg"
						     data-thumb-src="https://megabyteplus.ru/upload/screens/ma_screen3.jpg">
							<img data-lazy-src="https://megabyteplus.ru/upload/screens/ma_screen3.jpg" class="img-fluid rounded-3"
							     width="480" height="800" alt="Скриншот 3">
						</div>
						<div class="f-carousel__slide" data-fancybox="gallery"
						     data-src="https://megabyteplus.ru/upload/screens/ma_screen4.jpg"
						     data-thumb-src="https://megabyteplus.ru/upload/screens/ma_screen4.jpg">
							<img data-lazy-src="https://megabyteplus.ru/upload/screens/ma_screen4.jpg" class="img-fluid rounded-3"
							     width="480" height="800" alt="Скриншот 4">
						</div>
						<div class="f-carousel__slide" data-fancybox="gallery"
						     data-src="https://megabyteplus.ru/upload/screens/ma_screen5.jpg"
						     data-thumb-src="https://megabyteplus.ru/upload/screens/ma_screen5.jpg">
							<img data-lazy-src="https://megabyteplus.ru/upload/screens/ma_screen5.jpg" class="img-fluid rounded-3"
							     width="480" height="800" alt="Скриншот 5">
						</div>
						<div class="f-carousel__slide" data-fancybox="gallery"
						     data-src="https://megabyteplus.ru/upload/screens/ma_screen6.jpg"
						     data-thumb-src="https://megabyteplus.ru/upload/screens/ma_screen6.jpg">
							<img data-lazy-src="https://megabyteplus.ru/upload/screens/ma_screen6.jpg" class="img-fluid rounded-3"
							     width="480" height="800" alt="Скриншот 6">
						</div>
					</div>
				</div>
			
			</div>
		</section>
		
		<section id="advantages" class="py-5 z-2">
			<div class="container pb-5">
				<h2 class="mainpage-text fw-semibold text-center mx-auto mb-4 montserrat-font">
					Ключевые возможности системы
				</h2>
				
				<div class="row g-4 mt-2">
					<div class="col-md-6 col-lg-4">
						<div class="card h-100 border-0 shadow-sm rounded-4 border-bottom border-primary border-3">
							<div class="card-body p-4">
								<div
										class="icon-circle bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center mb-4">
									<i class="bi bi-cart-check fs-3"></i>
								</div>
								<h4 class="fw-bold mb-3">Учет и продажи</h4>
								<p class="text-secondary mb-0">
									Отражение фактов прихода, перемещения и расхода препаратов. Поддержка розничных продаж населению с
									автоматической отправкой отчетов в головную организацию.
								</p>
							</div>
						</div>
					</div>
					
					<div class="col-md-6 col-lg-4">
						<div class="card h-100 border-0 shadow-sm rounded-4 border-bottom border-warning border-3">
							<div class="card-body p-4">
								<div
										class="icon-circle bg-warning-subtle text-warning-emphasis rounded-circle d-flex align-items-center justify-content-center mb-4">
									<i class="bi bi-upc-scan fs-3"></i>
								</div>
								<h4 class="fw-bold mb-3">Сканирование КИЗ</h4>
								<p class="text-secondary mb-0">
									Подбор маркированных товаров путем сканирования контрольно-идентификационных знаков для соблюдения
									требований системы «Честный Знак».
								</p>
							</div>
						</div>
					</div>
					
					<div class="col-md-6 col-lg-4">
						<div class="card h-100 border-0 shadow-sm rounded-4 border-bottom border-info border-3">
							<div class="card-body p-4">
								<div
										class="icon-circle bg-info-subtle text-info-emphasis rounded-circle d-flex align-items-center justify-content-center mb-4">
									<i class="bi bi-bar-chart-fill fs-3"></i>
								</div>
								<h4 class="fw-bold mb-3">Аналитика и сроки</h4>
								<p class="text-secondary mb-0">
									Формирование отчетов по текущим остаткам, розничным продажам и оборотной ведомости. Автоматический
									контроль и подсветка товаров с истекающим сроком годности.
								</p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		
		<section id="workflow" class="py-5">
			<div class="container py-4">
				<h2 class="mainpage-text fw-semibold text-center mx-auto mb-4 montserrat-font">
					Сценарии работы в приложении
				</h2>
				
				<div class="row align-items-center mb-5 pb-4">
					<div class="col-lg-5 order-lg-2 mb-4 mb-lg-0">
						<div class="p-4 bg-white rounded-4 shadow-sm border border-primary-subtle text-center">
							<i class="bi bi-phone-vibrate text-primary display-1 mb-3"></i>
						</div>
					</div>
					<div class="col-lg-7 order-lg-1 pe-lg-5">
						<h3 class="fw-bold mb-3 text-dark">Быстрый старт и настройка доступа</h3>
						<p class="text-secondary mb-4">Первичная регистрация производится в несколько простых шагов без сложных
							технических процессов.</p>
						<ul class="list-unstyled text-secondary">
							<li class="mb-3 d-flex align-items-start">
								<i class="bi bi-check-circle-fill text-success mt-1 me-3"></i>
								<span>Приложение автоматически загружает наименование организации и данные рабочего места.</span>
							</li>
							<li class="mb-3 d-flex align-items-start">
								<i class="bi bi-check-circle-fill text-success mt-1 me-3"></i>
								<span>Разовая актуализация позволяет мгновенно загрузить текущие остатки медикаментов со склада.</span>
							</li>
						</ul>
					</div>
				</div>
				
				<div class="row align-items-center mb-5 pb-4">
					<div class="col-lg-5 mb-4 mb-lg-0">
						<div class="p-4 bg-white rounded-4 shadow-sm border border-info text-center">
							<i class="bi bi-box-seam text-info display-1 mb-3"></i>
						</div>
					</div>
					<div class="col-lg-7 ps-lg-5">
						<h3 class="fw-bold mb-3 text-dark">Работа с документами и остатками</h3>
						<p class="text-secondary mb-4">Вся логистика медикаментов легко управляется со смартфона.</p>
						<ul class="list-unstyled text-secondary">
							<li class="mb-3 d-flex align-items-start">
								<i class="bi bi-check-circle-fill text-success mt-1 me-3"></i>
								<span>Приложение загружает и отображает все приходные документы и перемещения.</span>
							</li>
							<li class="mb-3 d-flex align-items-start">
								<i class="bi bi-check-circle-fill text-success mt-1 me-3"></i>
								<span>Формирование заявок на лекарственные препараты для отправки на основной склад (доступен как поштучный, так и групповой подбор номенклатуры).</span>
							</li>
						</ul>
					</div>
				</div>
				
				<div class="row align-items-center">
					<div class="col-lg-5 order-lg-2 mb-4 mb-lg-0">
						<div class="p-4 bg-white rounded-4 shadow-sm border border-warning text-center">
							<i class="bi bi-qr-code-scan text-warning display-1 mb-3"></i>
						</div>
					</div>
					<div class="col-lg-7 order-lg-1 pe-lg-5">
						<h3 class="fw-bold mb-3 text-dark">Интеллектуальная система продаж</h3>
						<p class="text-secondary mb-4">Оптимизировано для быстрой работы фармацевта и точного учета.</p>
						<ul class="list-unstyled text-secondary">
							<li class="mb-3 d-flex align-items-start">
								<i class="bi bi-exclamation-triangle-fill text-warning mt-1 me-3"></i>
								<span><strong>Интеграция с МДЛП:</strong> Сканирование КИЗ через камеру устройства для подбора маркированных товаров.</span>
							</li>
							<li class="mb-3 d-flex align-items-start">
								<i class="bi bi-check-circle-fill text-success mt-1 me-3"></i>
								<span><strong>Частичная продажа:</strong> Возможность разделить упаковку и указать точное количество первичных упаковок для отпуска.</span>
							</li>
							<li class="mb-3 d-flex align-items-start">
								<i class="bi bi-exclamation-octagon-fill text-danger mt-1 me-3"></i>
								<span><strong>Контроль сроков:</strong> Система подсвечивает товары и выдает звуковое предупреждение при попытке добавить препарат с истекшим сроком годности.</span>
							</li>
						</ul>
					</div>
				</div>
			</div>
		</section>
		
		<section id="reports" class="py-5">
			<div class="container py-4 text-white">
				<h2 class="mainpage-text fw-semibold text-center mx-auto mb-5 text-dark montserrat-font">
					Отчетность и синхронизация данных
				</h2>
				<div class="row p-4 rounded-5 g-4" style="background-color: #2b6295;">
					<div class="col-md-6 col-lg-3">
						<div class="card bg-transparent border-0 text-center">
							<i class="bi bi-boxes display-4 text-info mb-3"></i>
							<h5 class="fw-bold text-white">Остатки товаров</h5>
							<p class="small text-white-50">Контроль текущего наличия маркированных и немаркированных позиций.</p>
						</div>
					</div>
					<div class="col-md-6 col-lg-3">
						<div class="card bg-transparent border-0 text-center">
							<i class="bi bi-receipt display-4 text-info mb-3"></i>
							<h5 class="fw-bold text-white">Розничные продажи</h5>
							<p class="small text-white-50">Просмотр сумм реализованных товаров за выбранный период. Отправка сводных
								отчетов.</p>
						</div>
					</div>
					<div class="col-md-6 col-lg-3">
						<div class="card bg-transparent border-0 text-center">
							<i class="bi bi-arrow-left-right display-4 text-info mb-3"></i>
							<h5 class="fw-bold text-white">Оборотная ведомость</h5>
							<p class="small text-white-50">Движения товаров (поступления и расход) в ценовом и количественном
								выражении.</p>
						</div>
					</div>
					<div class="col-md-6 col-lg-3">
						<div class="card bg-transparent border-0 text-center">
							<i class="bi bi-calendar-x display-4 text-info mb-3"></i>
							<h5 class="fw-bold text-white">Отчет по срокам</h5>
							<p class="small text-white-50">Своевременное выявление препаратов с заканчивающимся сроком годности.</p>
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
					<a class="nav-link toc-item" href="#advantages">Преимщуества</a>
					<a class="nav-link toc-item" href="#workflow">Рабочий процесс</a>
					<a class="nav-link toc-item" href="#reports">Отчеты</a>
				</nav>
			</nav>
		</div>
	</aside>
	
	<div class="offcanvas offcanvas-bottom" tabindex="-1" id="tocOffcanvas" aria-labelledby="tocOffcanvasLabel"
	     aria-modal="true" role="dialog">
		<div class="offcanvas-header">
			<h5 class="offcanvas-title" id="tocOffcanvasLabel">На этой странице...</h5>
			<button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
		</div>
		<div class="offcanvas-body h-100 overflow-hidden small">
			<nav class="nav d-flex flex-column h-100 pe-3">
				<a class="btn text-start nav-link" href="#advantages">Преимщуества</a>
				<a class="btn text-start nav-link" href="#workflow">Рабочий процесс</a>
				<a class="btn text-start nav-link" href="#reports">Отчеты</a>
			</nav>
		</div>
	</div>

@endsection