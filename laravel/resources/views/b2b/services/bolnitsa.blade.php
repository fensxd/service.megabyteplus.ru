@extends('layouts.b2b')


@section('content')
	
	<main style="z-index: 2; grid-area: main / 2;" class="mt-2">
		
		<section id="hero" class="py-5">
			<div class="container py-4" style="max-width: 75rem !important;">
				<div class="d-flex flex-column flex-nowrap text-center align-items-center">
					<h1 class="fw-bold display-5 mb-3 montserrat-font text-dark">Учет Медикаментов в Больницах</h1>
					<p class="lead text-secondary mb-4 col-12 col-lg-8 montserrat-font">
						Автоматизируйте рутинную работу ...
					</p>
					<div class="d-flex gap-3">
						<button class="btn btn-primary btn-lg fw-semibold rounded-3 px-4" data-bs-toggle="modal"
						        data-bs-target="#leadModal">Запросить демо
						</button>
					</div>
				</div>
			</div>
		</section>
		
		<section id="features" class="py-5 bg-light rounded-5 mx-3" x-data="{ activeTab: 'head' }">
			<div class="container py-4">
				<h2 class="mainpage-text fw-semibold text-center mx-auto mb-4 montserrat-font">Решение ваших задач на каждом
					рабочем месте</h2>
				
				<ul class="nav nav-pills justify-content-center gap-2 mb-5">
					<li class="nav-item">
						<button class="nav-link rounded-pill px-4 fw-semibold"
						        :class="activeTab === 'head' ? 'active bg-primary' : 'bg-white text-dark border'"
						        @click="activeTab = 'head'">Заведующему
						</button>
					</li>
					<li class="nav-item">
						<button class="nav-link rounded-pill px-4 fw-semibold"
						        :class="activeTab === 'prov' ? 'active bg-primary' : 'bg-white text-dark border'"
						        @click="activeTab = 'prov'">Провизору
						</button>
					</li>
					<li class="nav-item">
						<button class="nav-link rounded-pill px-4 fw-semibold"
						        :class="activeTab === 'it' ? 'active bg-primary' : 'bg-white text-dark border'"
						        @click="activeTab = 'it'">Сисадмину
						</button>
					</li>
				</ul>
				
				<div class="row justify-content-between align-items-center g-4">
					<div class="col-md-6">
						
						<div x-show="activeTab === 'head'" x-transition>
							<h3 class="fw-bold text-primary montserrat-font mb-4">Управление лекарственным обеспечением</h3>
							<ul class="list-unstyled d-flex flex-column gap-4">
								<li class="d-flex align-items-start gap-3">
									<i class="bi bi-check-circle-fill text-success fs-4 mt-1"></i>
									<div>
										<div class="fw-bold text-dark fs-5 mb-1 montserrat-font">Планирование и контроль запасов</div>
										<div class="text-secondary">Программа помогает контролировать остатки медикаментов, минимальные
											запасы, сроки годности и потребность подразделений.
										</div>
									</div>
								</li>
								<li class="d-flex align-items-start gap-3">
									<i class="bi bi-check-circle-fill text-success fs-4 mt-1"></i>
									<div>
										<div class="fw-bold text-dark fs-5 mb-1 montserrat-font">Контроль закупок и контрактов</div>
										<div class="text-secondary">Доступен учет поставок, источников финансирования, спецификаций и
											исполнения контрактов.
										</div>
									</div>
								</li>
								<li class="d-flex align-items-start gap-3">
									<i class="bi bi-check-circle-fill text-success fs-4 mt-1"></i>
									<div>
										<div class="fw-bold text-dark fs-5 mb-1 montserrat-font">Прозрачная отчетность</div>
										<div class="text-secondary">Система формирует отчеты и печатные формы для внутреннего контроля,
											бухгалтерии и проверяющих органов.
										</div>
									</div>
								</li>
							</ul>
						</div>
						
						<div x-show="activeTab === 'prov'" x-transition style="display: none;">
							<h3 class="fw-bold text-primary montserrat-font mb-4">Автоматизация ежедневной работы с ЛП</h3>
							<ul class="list-unstyled d-flex flex-column gap-4">
								<li class="d-flex align-items-start gap-3">
									<i class="bi bi-check-circle-fill text-success fs-4 mt-1"></i>
									<div>
										<div class="fw-bold text-dark fs-5 mb-1 montserrat-font">Минимум ручных операций</div>
										<div class="text-secondary">Приемка, перемещение, списание, выдача и контроль остатков выполняются в
											единой системе с максимальной автоматизацией.
										</div>
									</div>
								</li>
								<li class="d-flex align-items-start gap-3">
									<i class="bi bi-check-circle-fill text-success fs-4 mt-1"></i>
									<div>
										<div class="fw-bold text-dark fs-5 mb-1 montserrat-font">Работа с маркировкой</div>
										<div class="text-secondary">Поддерживается работа с маркированными ЛП, сканерами и ТСД. Прямая
											работа с регистратором выбытия сводится к минимуму.
										</div>
									</div>
								</li>
								<li class="d-flex align-items-start gap-3">
									<i class="bi bi-check-circle-fill text-success fs-4 mt-1"></i>
									<div>
										<div class="fw-bold text-dark fs-5 mb-1 montserrat-font">Контроль и предупреждения</div>
										<div class="text-secondary">Система предупреждает о сроках годности, забракованных сериях и
											препаратах, приостановленных в обороте.
										</div>
									</div>
								</li>
							</ul>
						</div>
						
						<div x-show="activeTab === 'it'" x-transition style="display: none;">
							<h3 class="fw-bold text-primary montserrat-font mb-4">Настройка и стабильная эксплуатация</h3>
							<ul class="list-unstyled d-flex flex-column gap-4">
								<li class="d-flex align-items-start gap-3">
									<i class="bi bi-check-circle-fill text-success fs-4 mt-1"></i>
									<div>
										<div class="fw-bold text-dark fs-5 mb-1 montserrat-font">Рабочие места и доступы</div>
										<div class="text-secondary">В системе настраиваются пользователи, роли, права доступа, электронная
											подпись и параметры рабочих мест.
										</div>
									</div>
								</li>
								<li class="d-flex align-items-start gap-3">
									<i class="bi bi-check-circle-fill text-success fs-4 mt-1"></i>
									<div>
										<div class="fw-bold text-dark fs-5 mb-1 montserrat-font">Оборудование для маркировки</div>
										<div class="text-secondary">Наши специалисты помогают с подключением сканеров, ТСД и регистраторов
											выбытия.
										</div>
									</div>
								</li>
								<li class="d-flex align-items-start gap-3">
									<i class="bi bi-check-circle-fill text-success fs-4 mt-1"></i>
									<div>
										<div class="fw-bold text-dark fs-5 mb-1 montserrat-font">Интеграции и обмены</div>
										<div class="text-secondary">Поддерживается обмен с МДЛП, 1С:БГУ, бухгалтерскими системами и
											различными МИС.
										</div>
									</div>
								</li>
							</ul>
						</div>
					
					</div>
					
					<div class="col-md-5">
						<div class="p-3 border border-2 border-primary-subtle rounded-4 bg-white shadow-sm text-center">
							<img :src="'/upload/tab-' + activeTab + '.png'" class="img-fluid rounded-3" alt="Интерфейс АРМ">
						</div>
					</div>
				</div>
			</div>
		</section>
		
		<section id="financing" class="py-5">
			<div class="container py-4">
				<div class="row align-items-center g-4 mb-5">
					<div class="col-lg-7">
						<span class="badge bg-primary-subtle text-primary border rounded-pill mb-3 px-3 py-2 montserrat-font">Бюджетным и коммерческим ЛПУ</span>
						<h2 class="mainpage-text fw-semibold montserrat-font mb-3">Точный сквозной учет госконтрактов и
							финансирования</h2>
						<p class="text-secondary fs-5 montserrat-font">Полный контроль выполнения спецификаций, отслеживание лимитов
							и автоматическая сверка цен ЖНВЛП с государственным реестром.</p>
					</div>
					<div class="col-lg-5 d-flex gap-2 flex-wrap justify-content-lg-end">
						<span class="badge bg-white text-dark border shadow-sm p-3 fs-6 rounded-3"><i
									class="bi bi-wallet2 text-primary me-2"></i>Разрез учета: <strong>КФО</strong></span>
						<span class="badge bg-white text-dark border shadow-sm p-3 fs-6 rounded-3"><i
									class="bi bi-bank text-primary me-2"></i>Разрез учета: <strong>КПС</strong></span>
						<span class="badge bg-white text-dark border shadow-sm p-3 fs-6 rounded-3"><i
									class="bi bi-cash-coin text-primary me-2"></i>Разрез учета: <strong>ИФО</strong></span>
					</div>
				</div>
				
				<div class="row justify-content-center g-4">
					<div class="col-md-4">
						<div class="p-4 border rounded-4 bg-white h-100 shadow-sm d-flex flex-column">
							<div
									class="icon-square bg-primary-subtle text-primary rounded-3 p-3 fs-3 d-inline-flex mb-3 align-self-start">
								<i class="bi bi-file-earmark-check"></i>
							</div>
							<h5 class="fw-bold text-dark montserrat-font mb-2">Учет в разрезе госконтрактов</h5>
							<p class="text-secondary small mb-0">Привязка спецификаций контрактов к поступающим партиям, контроль
								объемов и сумм исполнения.</p>
						</div>
					</div>
					<div class="col-md-4">
						<div class="p-4 border rounded-4 bg-white h-100 shadow-sm d-flex flex-column">
							<div
									class="icon-square bg-primary-subtle text-primary rounded-3 p-3 fs-3 d-inline-flex mb-3 align-self-start">
								<i class="bi bi-shield-check"></i>
							</div>
							<h5 class="fw-bold text-dark montserrat-font mb-2">Контроль ЖНВЛП</h5>
							<p class="text-secondary small mb-0">Автоматическая сверка цен с государственным реестром предельных цен,
								исключающая риск нарушений ценообразования.</p>
						</div>
					</div>
					<div class="col-md-4">
						<div class="p-4 border rounded-4 bg-white h-100 shadow-sm d-flex flex-column">
							<div
									class="icon-square bg-primary-subtle text-primary rounded-3 p-3 fs-3 d-inline-flex mb-3 align-self-start">
								<i class="bi bi-diagram-3"></i>
							</div>
							<h5 class="fw-bold text-dark montserrat-font mb-2">Формулярный учет</h5>
							<p class="text-secondary small mb-0">Поддержка сложных контрактных отчетов (исполненные, не исполненные,
								частично исполненные).</p>
						</div>
					</div>
					<div class="col-md-6">
						<div class="p-4 border rounded-4 bg-white h-100 shadow-sm d-flex flex-column">
							<div
									class="icon-square bg-primary-subtle text-primary rounded-3 p-3 fs-3 d-inline-flex mb-3 align-self-start">
								<i class="bi bi-bar-chart-line"></i>
							</div>
							<h5 class="fw-bold text-dark montserrat-font mb-2">Отчеты об экономии</h5>
							<p class="text-secondary small mb-0">Анализ исполнения контрактов, остатков и движения ЛП помогает
								контролировать объемы поставок и суммы закупок.</p>
						</div>
					</div>
					<div class="col-md-6">
						<div class="p-4 border rounded-4 bg-white h-100 shadow-sm d-flex flex-column">
							<div
									class="icon-square bg-primary-subtle text-primary rounded-3 p-3 fs-3 d-inline-flex mb-3 align-self-start">
								<i class="bi bi-clipboard2-data"></i>
							</div>
							<h5 class="fw-bold text-dark montserrat-font mb-2">Бухгалтерский отчет в разрезах</h5>
							<p class="text-secondary small mb-0">Формирование отчетности в разрезах ИФО, КФО и КПС для передачи в
								1С:БГУ, бухгалтерские системы и МИС.</p>
						</div>
					</div>
				</div>
			</div>
		</section>
		
		<section id="regulation" class="py-5">
			<div class="container py-4">
				<div class="mb-5 text-center">
					<h2 class="mainpage-text fw-semibold montserrat-font mx-auto">Контроль фальсифицированных и забракованных
						ЛС</h2>
				</div>
				
				<div class="p-4 p-md-5 border border-primary border-2 rounded-4 bg-white shadow-sm mb-4">
					<div class="row align-items-center g-4">
						<div class="col-lg-7">
							<div class="d-flex align-items-center gap-2 text-primary fw-bold mb-3 montserrat-font">
								<i class="bi bi-shield-lock-fill fs-4"></i> Соответствие 532-ФЗ и Росздравнадзору
							</div>
							<h3 class="fw-bold mb-3 montserrat-font text-dark">Автоматический барьер для брака</h3>
							<p class="text-secondary mb-0 fs-6 lh-base">
								Система непрерывно сверяет партии медикаментов с обновляемой базой забракованных препаратов
								Росздравнадзора. Программа блокирует списание и выдачу опасных медикаментов на этапе сканирования.
							</p>
						</div>
						<div class="col-lg-5">
							<div class="bg-light rounded-4 p-4 shadow-sm border border-secondary-subtle h-100">
								<div class="text-uppercase text-secondary small fw-bold mb-3">Штрафы по 532-ФЗ без автоконтроля:</div>
								<div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
									<span class="fs-6 fw-semibold text-dark">Юридические лица:</span>
									<span class="fw-bold text-danger fs-5">до 5 000 000 ₽</span>
								</div>
								<div class="d-flex justify-content-between align-items-center">
									<span class="fs-6 fw-semibold text-dark">Должностные лица:</span>
									<span class="fw-bold text-danger fs-5">до 600 000 ₽</span>
								</div>
							</div>
						</div>
					</div>
				</div>
				
				<div class="p-4 p-md-5 border border-light bg-primary-subtle rounded-4 shadow-sm">
					<div class="row align-items-center gx-4">
						<div class="col-lg-9">
							<h4 class="fw-bold text-primary montserrat-font mb-3">Преодолейте регуляторные риски</h4>
							<p class="text-secondary mb-4">Мы решим любые вопросы связанные с автоматизацией контроля за
								фальсификатом:</p>
							<div class="d-flex flex-wrap gap-2">
								<span class="badge bg-white text-dark border p-3 fw-semibold fs-6 shadow-sm rounded-pill"><i
											class="bi bi-check-circle-fill text-success me-2"></i>Сверка с базами Росздравнадзора</span>
								<span class="badge bg-white text-dark border p-3 fw-semibold fs-6 shadow-sm rounded-pill"><i
											class="bi bi-check-circle-fill text-success me-2"></i>Централизованный контроль учреждений</span>
								<span class="badge bg-white text-dark border p-3 fw-semibold fs-6 shadow-sm rounded-pill"><i
											class="bi bi-check-circle-fill text-success me-2"></i>Автоматическая актуализация данных</span>
								<span class="badge bg-white text-dark border p-3 fw-semibold fs-6 shadow-sm rounded-pill"><i
											class="bi bi-check-circle-fill text-success me-2"></i>Полное соответствие с требованиями ФЗ</span>
							</div>
						</div>
						<div class="col-lg-3 d-none d-lg-flex justify-content-center">
							<i class="bi bi-safe2 text-primary opacity-50" style="font-size: 8rem;"></i>
						</div>
					</div>
				</div>
			</div>
		</section>
		
		<section id="medsummary" class="py-5 bg-light rounded-5 mx-3">
			<div class="container py-4">
				<h3 class="fw-bold text-center mb-5 montserrat-font">Автоматическое формирование медицинской отчетности</h3>
				<div class="row justify-content-center g-4">
					<div class="col-md-6 col-lg-3">
						<div
								class="p-4 bg-white rounded-4 border shadow-sm text-center h-100 d-flex flex-column align-items-center">
							<div class="icon-square bg-primary-subtle text-primary rounded-circle p-3 fs-2 mb-3">
								<i class="bi bi-file-earmark-medical"></i>
							</div>
							<h6 class="fw-bold montserrat-font mb-2">Журналы ПКУ</h6>
							<span class="small text-secondary">Электронный учет наркотических и сильнодействующих веществ.</span>
						</div>
					</div>
					<div class="col-md-6 col-lg-3">
						<div
								class="p-4 bg-white rounded-4 border shadow-sm text-center h-100 d-flex flex-column align-items-center">
							<div class="icon-square bg-primary-subtle text-primary rounded-circle p-3 fs-2 mb-3">
								<i class="bi bi-journal-text"></i>
							</div>
							<h6 class="fw-bold montserrat-font mb-2">Формы 1, 2, 6-МЗ</h6>
							<span class="small text-secondary">Отчеты о движении и расходе лекарственных средств.</span>
						</div>
					</div>
					<div class="col-md-6 col-lg-3">
						<div
								class="p-4 bg-white rounded-4 border shadow-sm text-center h-100 d-flex flex-column align-items-center">
							<div class="icon-square bg-info-subtle text-info rounded-circle p-3 fs-2 mb-3">
								<i class="bi bi-journal-check"></i>
							</div>
							<h6 class="fw-bold montserrat-font mb-2">Формы 7, 11-МЗ</h6>
							<span class="small text-secondary">Сводная аналитика для Минздрава на основе первичных данных.</span>
						</div>
					</div>
					<div class="col-md-6 col-lg-3">
						<div
								class="p-4 bg-white rounded-4 border shadow-sm text-center h-100 d-flex flex-column align-items-center">
							<div class="icon-square bg-primary-subtle text-primary rounded-circle p-3 fs-2 mb-3">
								<i class="bi bi-pie-chart"></i>
							</div>
							<h6 class="fw-bold montserrat-font mb-2">МОЛС Росздравнадзора</h6>
							<span class="small text-secondary">Подготовка ежемесячных отчетов для отправки в мониторинг.</span>
						</div>
					</div>
				</div>
			</div>
		</section>
		
		<section id="chznak" class="py-5">
			<div class="container py-4">
				<h3 class="fw-bold text-center mb-5 montserrat-font">Простой контур работы с Честным ЗНАКом</h3>
				<div class="row g-4">
					
					<div class="col-12 col-md-4">
						<div class="p-4 border rounded-4 bg-white h-100 position-relative shadow-sm">
							<span class="fs-1 fw-bold text-primary opacity-25 position-absolute top-0 end-0 me-3 mt-2">01</span>
							<div class="icon-square bg-primary-subtle text-primary rounded-3 p-3 fs-3 d-inline-flex mb-3">
								<i class="bi bi-box-seam"></i>
							</div>
							<h5 class="fw-bold text-dark montserrat-font mb-2">Приемка товара</h5>
							<p class="text-secondary fs-6 m-0">
								Сверка прямых и обратных акцептов по ЭДО прямо при получении накладных.
							</p>
						</div>
					</div>
					
					<div class="col-12 col-md-4">
						<div class="p-4 border rounded-4 bg-white h-100 position-relative shadow-sm">
							<span class="fs-1 fw-bold text-primary opacity-25 position-absolute top-0 end-0 me-3 mt-2">02</span>
							<div class="icon-square bg-info-subtle text-info rounded-3 p-3 fs-3 d-inline-flex mb-3">
								<i class="bi bi-qr-code-scan"></i>
							</div>
							<h5 class="fw-bold text-dark montserrat-font mb-2">Сканирование DataMatrix</h5>
							<p class="text-secondary fs-6 m-0">
								Проверка статусов кодов маркировки через ГИС МДЛП в режиме реального времени.
							</p>
						</div>
					</div>
					
					<div class="col-12 col-md-4">
						<div class="p-4 border rounded-4 bg-white h-100 position-relative shadow-sm">
							<span class="fs-1 fw-bold text-primary opacity-25 position-absolute top-0 end-0 me-3 mt-2">03</span>
							<div class="icon-square bg-primary-subtle text-primary rounded-3 p-3 fs-3 d-inline-flex mb-3">
								<i class="bi bi-receipt-cutoff"></i>
							</div>
							<h5 class="fw-bold text-dark montserrat-font mb-2">Авто-выбытие</h5>
							<p class="text-secondary fs-6 m-0">
								Автоматическая передача данных в систему Честный ЗНАК при пробитии чека или списании.
							</p>
						</div>
					</div>
				
				</div>
			</div>
		</section>
		
		<section id="mismodule" class="py-5" x-data="integrationsApp()">
			<div class="container py-4">
				<div class="p-4 p-md-5 border border-light bg-white rounded-5 shadow-sm">
					<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-5 gap-3">
						<div>
							<h3 class="fw-bold montserrat-font mb-2">Готовые интеграции с МИС и гос. сервисами</h3>
							<p class="text-secondary fs-6 mb-0">Выберите систему, чтобы посмотреть состав обмена данными</p>
						</div>
						
						<div class="btn-group shadow-sm" role="group">
							<button type="button" class="btn px-4 fw-semibold"
							        :class="filter === 'mis' ? 'btn-primary' : 'btn-outline-primary'" @click="filter = 'mis'">МИС
							</button>
							<button type="button" class="btn px-4 fw-semibold"
							        :class="filter === 'gos' ? 'btn-primary' : 'btn-outline-primary'" @click="filter = 'gos'">МИАЦ
							</button>
							<button type="button" class="btn px-4 fw-semibold"
							        :class="filter === 'acc' ? 'btn-primary' : 'btn-outline-primary'" @click="filter = 'acc'">
								Бухгалтерия
							</button>
						</div>
					</div>
					
					<div class="row justify-content-center g-4">
						<template x-for="item in filteredIntegrations" :key="item.id">
							<div class="col-md-6 col-lg-4">
								<div class="p-4 border rounded-4 bg-light h-100 shadow-sm d-flex flex-column justify-content-between"
								     :class="selectedMis?.id === item.id ? 'border-primary border-2 bg-white' : 'border-light'"
								     @click="selectMis(item)" style="cursor: pointer; transition: all 0.2s ease;">
									<div>
										<div class="d-flex align-items-center justify-content-between mb-3">
											<span class="badge rounded-pill px-3 py-2"
											      :class="item.ready ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-secondary-subtle text-secondary border border-secondary-subtle'"
											      x-text="item.status"></span>
											<span class="text-secondary small fw-semibold" x-text="item.protocol"></span>
										</div>
										<h5 class="fw-bold text-dark montserrat-font mb-2" x-text="item.name"></h5>
										<p class="text-secondary small" x-text="item.description"></p>
									</div>
									<div
											class="pt-3 border-top border-secondary-subtle d-flex justify-content-between align-items-center mt-3">
										<span class="small text-primary fw-semibold" x-text="item.type"></span>
										<div class="icon-square bg-white text-primary rounded-circle p-2 shadow-sm">
											<i class="bi bi-arrow-right"></i>
										</div>
									</div>
								</div>
							</div>
						</template>
					</div>
					
					<div x-show="selectedMis" x-transition
					     class="mt-5 p-4 bg-light border border-secondary-subtle rounded-4 shadow-sm">
						<div class="d-flex justify-content-between align-items-center mb-4">
							<h5 class="fw-bold text-primary montserrat-font mb-0">
								<i class="bi bi-arrow-left-right me-2"></i>Схема обмена с <span x-text="selectedMis?.name"></span>
							</h5>
							<button type="button" class="btn-close" @click="selectedMis = null"></button>
						</div>
						<div class="row g-4">
							<div class="col-md-6">
								<div class="bg-white p-4 rounded-4 border shadow-sm h-100">
									<strong class="text-success fs-5 d-block mb-3 montserrat-font"><i
												class="bi bi-box-arrow-in-down me-2"></i> Из <span x-text="selectedMis?.name"></span> в
										1С:</strong>
									<ul class="text-secondary mb-0 ps-3 lh-lg" x-html="selectedMis?.inFlow"></ul>
								</div>
							</div>
							<div class="col-md-6">
								<div class="bg-white p-4 rounded-4 border shadow-sm h-100">
									<strong class="text-info fs-5 d-block mb-3 montserrat-font"><i class="bi bi-box-arrow-up me-2"></i> Из
										1С в <span x-text="selectedMis?.name"></span>:</strong>
									<ul class="text-secondary mb-0 ps-3 lh-lg" x-html="selectedMis?.outFlow"></ul>
								</div>
							</div>
						</div>
					</div>
				
				</div>
			</div>
		</section>
		
		<section id="support" class="py-5 bg-light rounded-5 mx-3 mb-5">
			<div class="container py-4">
				<div class="mb-5 text-center">
					<h2 class="mainpage-text fw-semibold montserrat-font mx-auto mb-3">Сопровождение и техническая поддержка</h2>
					<p class="text-secondary fs-5 montserrat-font col-12 col-lg-8 mx-auto">Мы не оставляем вас один на один с
						программой. Наша команда обеспечивает стабильную работу системы и своевременные обновления.</p>
				</div>
				
				<div class="row g-4 justify-content-center">
					<div class="col-md-4">
						<div class="p-4 border border-light rounded-4 bg-white shadow-sm h-100">
							<div class="icon-square bg-primary-subtle text-primary rounded-3 p-3 fs-3 d-inline-flex mb-3">
								<i class="bi bi-headset"></i>
							</div>
							<h5 class="fw-bold text-dark montserrat-font mb-2">Горячая линия Helpdesk</h5>
							<p class="text-secondary small mb-0">Оперативные консультации провизоров и заведующих по телефону и в
								мессенджерах. Решение вопросов по честному знаку и учету.</p>
						</div>
					</div>
					<div class="col-md-4">
						<div class="p-4 border border-light rounded-4 bg-white shadow-sm h-100">
							<div class="icon-square bg-success-subtle text-success rounded-3 p-3 fs-3 d-inline-flex mb-3">
								<i class="bi bi-display"></i>
							</div>
							<h5 class="fw-bold text-dark montserrat-font mb-2">Удаленная помощь</h5>
							<p class="text-secondary small mb-0">Безопасное подключение наших инженеров к рабочим местам для
								оперативной настройки оборудования и устранения сбоев.</p>
						</div>
					</div>
					<div class="col-md-4">
						<div class="p-4 border border-light rounded-4 bg-white shadow-sm h-100">
							<div class="icon-square bg-info-subtle text-info rounded-3 p-3 fs-3 d-inline-flex mb-3">
								<i class="bi bi-arrow-repeat"></i>
							</div>
							<h5 class="fw-bold text-dark montserrat-font mb-2">Регулярные обновления</h5>
							<p class="text-secondary small mb-0">Автоматическая установка обновлений платформы в связи с изменениями
								законодательства, ФЗ и требований МДЛП.</p>
						</div>
					</div>
				</div>
			</div>
		</section>
		
		<section id="mobile" class="py-5 mb-5">
			<div class="container">
				<div class="bg-primary text-white rounded-5 p-4 p-md-5 position-relative overflow-hidden shadow">
					<div class="position-absolute top-0 end-0 h-100 w-50"
					     style="background: radial-gradient(circle at top right, rgba(255,255,255,0.1), transparent 70%);"></div>
					<div class="row align-items-center position-relative">
						<div class="col-lg-8 z-1">
                  <span class="badge bg-white text-primary rounded-pill fw-bold mb-4 px-3 py-2 montserrat-font">
                    <i class="bi bi-gift-fill me-1"></i> Бесплатный модуль в комплекте
                  </span>
							<h3 class="fw-bold display-6 mb-3 montserrat-font">Мобильная Аптека для ФАП и выездных точек</h3>
							<p class="text-white opacity-75 fs-5 mb-4 montserrat-font lh-base col-12 col-lg-10">
								Автономный АРМ прямо на смартфоне: сканирование камера-сканером, инвентаризация и формирование заявки со
								склада без покупки дорогих ТСД.
							</p>
							<a href="/products/mobile-pharmacy/"
							   class="btn btn-light btn-lg fw-semibold text-primary px-4 rounded-3 shadow-sm">Подробнее о модуле</a>
						</div>
						<div class="col-lg-4 text-center mt-5 mt-lg-0 z-1 d-none d-md-block">
							<i class="bi bi-phone text-white opacity-25" style="font-size: 12rem;"></i>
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
					<a class="nav-link toc-item active" href="#features">Сценарии</a>
					<a class="nav-link toc-item active" href="#financing">Учет финансирования</a>
					<a class="nav-link toc-item active" href="#regulation">Контроль ЛС</a>
					<a class="nav-link toc-item active" href="#medsummary">Мед. отчетность</a>
					<a class="nav-link toc-item active" href="#chznak">Интеграция ЧЗ</a>
					<a class="nav-link toc-item active" href="#mismodule">Модули МИС</a>
					<a class="nav-link toc-item active" href="#mobile">Приложение</a>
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
				<a class="btn text-start nav-link" href="#features">Сценарии</a>
				<a class="btn text-start nav-link" href="#financing">Учет финансирования</a>
				<a class="btn text-start nav-link" href="#regulation">Контроль ЛС</a>
				<a class="btn text-start nav-link" href="#medsummary">Мед. отчетность</a>
				<a class="btn text-start nav-link" href="#chznak">Интеграция ЧЗ</a>
				<a class="btn text-start nav-link" href="#mismodule">Модули МИС</a>
				<a class="btn text-start nav-link" href="#mobile">Приложение</a>
			</nav>
		</div>
	</div>

@endsection