@extends('layouts.b2b')


@section('content')
	
	<main style="z-index: 2; grid-area: main / 2;" class="mt-2">
		<section id="hero" class="py-5">
			<div class="container py-4" style="max-width: 75rem !important;">
				<div class="d-flex flex-column flex-nowrap text-center align-items-center">
					<h2 class="fw-bold display-5 mb-3">Учет Медикаментов в Аптеках</h2>
					<p class="lead text-muted mb-4">Автоматизация розницы, автозаказ поставщикам и бесшовная работа с Честным
						ЗНАКом в одном окне.</p>
					<div class="d-flex gap-3">
						<button class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#leadModal">Запросить демо
						</button>
					</div>
				</div>
			</div>
		</section>
		
		<section id="advantages" class="py-5">
			<div class="container py-4">
				
				<div class="mb-5">
					<h2 class="mainpage-text fw-semibold text-center mx-auto">
						Главные преимущества для розничной аптеки
					</h2>
					<p class="text-secondary fs-5 montserrat-font text-center mx-auto mt-2 col-12 col-lg-8">
						Максимальная автоматизация рутинных процессов, защита от штрафов и запуск за наш счет.
					</p>
				</div>
				
				<div class="row g-4" data-masonry='{"percentPosition": true}'>
					
					<div class="col-12 col-md-6 col-lg-4 grid-item">
						<div
								class="p-4 border border-primary border-3 rounded-4 h-100 bg-white d-flex flex-column justify-content-between shadow-sm">
							<div>
								<div class="d-flex align-items-center justify-content-between mb-3">
									<div
											class="bg-primary-subtle text-primary rounded-3 p-3 fs-3 d-inline-flex align-items-center justify-content-center">
										<i class="bi bi-lightning-charge-fill"></i>
									</div>
									<span
											class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-2 montserrat-font">
                        -95% времени
                      </span>
								</div>
								<h4 class="text-primary fw-bold mb-2 montserrat-font">Автозагрузка накладных</h4>
								<p class="text-secondary montserrat-font fs-6 lh-base mb-0">
									Моментальный приход товаров из электронных систем заказов (<strong>ФАРМКОМАНДИР</strong>) и файлов
									поставщиков. Исключает ручной ввод тысяч наименований и существенно экономит рабочее время
									фармспециалистов.
								</p>
							</div>
						</div>
					</div>
					
					<div class="col-12 col-md-6 col-lg-4 grid-item">
						<div
								class="p-4 border border-primary border-3 rounded-4 h-100 bg-white d-flex flex-column justify-content-between shadow-sm">
							<div>
								<div class="d-flex align-items-center justify-content-between mb-3">
									<div
											class="bg-primary-subtle text-primary rounded-3 p-3 fs-3 d-inline-flex align-items-center justify-content-center">
										<i class="bi bi-shield-x"></i>
									</div>
									<span
											class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-2 montserrat-font">
                        Защита от штрафов
                      </span>
								</div>
								<h4 class="text-primary fw-bold mb-2 montserrat-font">Контроль фальсификатов и брака</h4>
								<p class="text-secondary montserrat-font fs-6 lh-base mb-0">
									Модуль проверки внедрен непосредственно в ПО и не требует сторонних сервисов. Базы забракованных и
									фальсифицированных ЛС регулярно обновляются с сайта Росздравнадзора. Автоматический контроль
									просроченных препаратов.
								</p>
							</div>
						</div>
					</div>
					
					<div class="col-12 col-md-6 col-lg-4 grid-item">
						<div
								class="p-4 border border-primary border-3 rounded-4 h-100 bg-white d-flex flex-column justify-content-between shadow-sm">
							<div>
								<div class="d-flex align-items-center justify-content-between mb-3">
									<div
											class="bg-primary-subtle text-primary rounded-3 p-3 fs-3 d-inline-flex align-items-center justify-content-center">
										<i class="bi bi-send-check-fill"></i>
									</div>
									<span
											class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-2 montserrat-font">
                        Без двойного ввода
                      </span>
								</div>
								<h4 class="text-primary fw-bold mb-2 montserrat-font">Интеграция с «РЕГИСТРАТОР»</h4>
								<p class="text-secondary montserrat-font fs-6 lh-base mb-0">
									Выгрузка данных в Центры сертификации лекарственных средств РФ нажатием одной кнопки прямо из
									приходной накладной. Никакого повторного ручного набора данных для контролирующих органов.
								</p>
							</div>
						</div>
					</div>
					
					<div class="col-12 col-md-6 col-lg-4 grid-item">
						<div
								class="p-4 border border-primary border-3 rounded-4 h-100 bg-white d-flex flex-column justify-content-between shadow-sm">
							<div>
								<div class="d-flex align-items-center justify-content-between mb-3">
									<div
											class="bg-primary-subtle text-primary rounded-3 p-3 fs-3 d-inline-flex align-items-center justify-content-center">
										<i class="bi bi-journal-bookmark-fill"></i>
									</div>
									<span
											class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-2 montserrat-font">
                        1С 8.3 & РЛС
                      </span>
								</div>
								<h4 class="text-primary fw-bold mb-2 montserrat-font">Обмен с 1С:Бухгалтерией и РЛС</h4>
								<p class="text-secondary montserrat-font fs-6 lh-base mb-0">
									Автоматическая передача оборотов медикаментов в «1С:Бухгалтерия 8.3» любой версии. Готовый
									номенклатурный справочник с легкой загрузкой из официального Регистра Лекарственных Средств России
									(РЛС).
								</p>
							</div>
						</div>
					</div>
					
					<div class="col-12 col-md-6 col-lg-4 grid-item">
						<div
								class="p-4 border border-primary border-3 rounded-4 h-100 bg-white d-flex flex-column justify-content-between shadow-sm">
							<div>
								<div class="d-flex align-items-center justify-content-between mb-3">
									<div
											class="bg-primary-subtle text-primary rounded-3 p-3 fs-3 d-inline-flex align-items-center justify-content-center">
										<i class="bi bi-qr-code-scan"></i>
									</div>
									<span
											class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-2 montserrat-font">
                        100% МДЛП
                      </span>
								</div>
								<h4 class="text-primary fw-bold mb-2 montserrat-font">Маркировка «Честный ЗНАК»</h4>
								<p class="text-secondary montserrat-font fs-6 lh-base mb-0">
									Полная поддержка работы с маркированными лекарствами: прямое и обратное акцептование, интеграция с
									Регистратором Выбытия (РВ), моментальный вывод из оборота при розничной продаже на ККТ.
								</p>
							</div>
						</div>
					</div>
					
					<div class="col-12 col-md-6 col-lg-4 grid-item">
						<div
								class="p-4 border border-primary border-3 rounded-4 h-100 bg-white d-flex flex-column justify-content-between shadow-sm">
							<div>
								<div class="d-flex align-items-center justify-content-between mb-3">
									<div
											class="bg-primary-subtle text-primary rounded-3 p-3 fs-3 d-inline-flex align-items-center justify-content-center">
										<i class="bi bi-headset"></i>
									</div>
									<span
											class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-2 montserrat-font">
                        1 месяц БЕСПЛАТНО
                      </span>
								</div>
								<h4 class="text-primary fw-bold mb-2 montserrat-font">Запуск «Под ключ» за наш счет</h4>
								<p class="text-secondary montserrat-font fs-6 lh-base mb-0">
									Мы проводим полный запуск вашей аптеки через приложения удаленного доступа, включая настройку ККТ,
									сканеров и ЭЦП. Затраты на межгород — за наш счет! Вы получаете <strong>1 месяц сопровождения
										бесплатно</strong>!
								</p>
							</div>
						</div>
					</div>
				
				</div>
				
				<div class="row my-5">
					<div class="col-12">
						<div
								class="p-4 p-lg-5 bg-primary text-white rounded-4 shadow d-flex flex-column flex-lg-row align-items-center justify-content-between gap-4">
							<div>
								<h3 class="fw-bold montserrat-font mb-2">Хотите протестировать систему в вашей аптеке?</h3>
								<p class="montserrat-font mb-0 fs-6 text-white-50">
									Установим демонстрационную версию, поможем настроить загрузку накладных от ваших поставщиков и покажем
									АРМ Кассира в действии.
								</p>
							</div>
							<div class="d-flex gap-3 flex-shrink-0">
								<a href="#contact"
								   class="btn btn-light text-primary fw-bold px-4 py-3 rounded-3 montserrat-font shadow-sm text-decoration-none">
									Попробовать 1 месяц бесплатно
								</a>
							</div>
						</div>
					</div>
				</div>
			
			</div>
		</section>
		
		<section id="incoming-docs" class="py-5">
			<div class="container py-4">
				
				<div class="mb-5">
					<h2 class="mainpage-text fw-semibold text-center mx-auto">
						Приходные документы и автоматизация приемки
					</h2>
					<p class="text-secondary fs-5 montserrat-font text-center mx-auto mt-2 col-12 col-lg-8">
						Полный цикл оприходования: от сверки с ФГИС МДЛП и ГИС МТ до интеллектуального расчета розничных цен.
					</p>
				</div>
				
				<div class="row g-3 mb-5">
					<div class="col-12 col-md-4">
						<div class="p-4 border rounded-4 bg-white h-100 position-relative shadow-sm">
							<span class="fs-1 fw-bold text-primary opacity-25 position-absolute top-0 end-0 me-3 mt-2">01</span>
							<div class="icon-square bg-primary-subtle text-primary rounded-3 p-3 fs-3 d-inline-flex mb-3">
								<i class="bi bi-file-earmark-arrow-down-fill"></i>
							</div>
							<h5 class="fw-bold text-primary montserrat-font mb-2">Загрузка и Сверка</h5>
							<p class="text-secondary fs-6 montserrat-font m-0">
								Импорт накладных из систем «ФАРМКОМАНДИР» или на прямую из ФГИС МДЛП (по прямому/обратному акцепту).
							</p>
						</div>
					</div>
					
					<div class="col-12 col-md-4">
						<div class="p-4 border rounded-4 bg-white h-100 position-relative shadow-sm">
							<span class="fs-1 fw-bold text-primary opacity-25 position-absolute top-0 end-0 me-3 mt-2">02</span>
							<div class="icon-square bg-info-subtle text-info rounded-3 p-3 fs-3 d-inline-flex mb-3">
								<i class="bi bi-qr-code-scan"></i>
							</div>
							<h5 class="fw-bold text-primary montserrat-font mb-2">Сканирование КИЗ</h5>
							<p class="text-secondary fs-6 montserrat-font m-0">
								Проверка кодов маркировки 2D-сканером или ТСД. Автоматический форматно-логический контроль по №1556.
							</p>
						</div>
					</div>
					
					<div class="col-12 col-md-4">
						<div class="p-4 border rounded-4 bg-white h-100 position-relative shadow-sm">
							<span class="fs-1 fw-bold text-primary opacity-25 position-absolute top-0 end-0 me-3 mt-2">03</span>
							<div class="icon-square bg-primary-subtle text-primary rounded-3 p-3 fs-3 d-inline-flex mb-3">
								<i class="bi bi-calculator-fill"></i>
							</div>
							<h5 class="fw-bold text-primary montserrat-font mb-2">Авто-ценообразование</h5>
							<p class="text-secondary fs-6 montserrat-font m-0">
								Мгновенный расчет розничной цены по формулам ЖНВЛП (304 НПА) и региональным шкалам наценки.
							</p>
						</div>
					</div>
				</div>
				
				<div class="row g-4 align-items-center">
					<div class="col-12 col-lg-5">
						<div class="p-4 border border-primary border-3 rounded-4 bg-white shadow-sm">
							<span class="badge bg-primary text-white mb-2">Учетные режимы</span>
							<h3 class="fw-bold text-primary montserrat-font mb-3">Поддержка всех схем поставки</h3>
							<p class="text-secondary montserrat-font fs-6 mb-4">
								Конфигурация адаптирована под любые типы поступающего аптечного ассортимента и поддерживает
								законодательные требования регуляторов.
							</p>
							
							<div class="d-flex align-items-start mb-3">
								<i class="bi bi-check-circle-fill text-success fs-4 me-3 mt-1"></i>
								<div>
									<h6 class="fw-bold mb-1 text-primary">Схема 702 (Оприходование)</h6>
									<p class="text-secondary fs-6 mb-0">Приемка без ожидания ответа поставщика и быстрый пуск в
										розницу.</p>
								</div>
							</div>
							
							<div class="d-flex align-items-start">
								<i class="bi bi-check-circle-fill text-success fs-4 me-3 mt-1"></i>
								<div>
									<h6 class="fw-bold mb-1 text-primary">Маркировка ГИС МТ</h6>
									<p class="text-secondary fs-6 mb-0">Полный контроль БАДов, антисептиков и медицинских изделий,
										косметика, бытовая химия и другие товарные группы</p>
								</div>
							</div>
						</div>
					</div>
					
					<div class="col-12 col-lg-7">
						<div class="row g-3">
							<div class="col-12">
								<div class="p-3 border rounded-3 bg-white d-flex align-items-center justify-content-between shadow-sm">
									<div class="d-flex align-items-center">
										<i class="bi bi-file-earmark-check text-primary fs-2 me-3"></i>
										<div>
											<h6 class="fw-bold text-primary mb-0">Приходная накладная</h6>
											<small class="text-secondary">Для немаркированного товара и ИМН. Генерация внутренних штрихкодов
												партий.</small>
										</div>
									</div>
									<span class="badge bg-primary-subtle text-primary border rounded-pill px-3">Учет</span>
								</div>
							</div>
							
							<div class="col-12">
								<div class="p-3 border rounded-3 bg-white d-flex align-items-center justify-content-between shadow-sm">
									<div class="d-flex align-items-center">
										<i class="bi bi-shield-check text-info fs-2 me-3"></i>
										<div>
											<h6 class="fw-bold text-primary mb-0">Уведомление о приемке (МДЛП)</h6>
											<small class="text-secondary">Прямой и обратный акцепт. Сверка с отправленными КИЗ.</small>
										</div>
									</div>
									<span class="badge bg-info-subtle text-info border rounded-pill px-3">МДЛП</span>
								</div>
							</div>
							
							<div class="col-12">
								<div class="p-3 border rounded-3 bg-white d-flex align-items-center justify-content-between shadow-sm">
									<div class="d-flex align-items-center">
										<i class="bi bi-upc text-warning fs-2 me-3"></i>
										<div>
											<h6 class="fw-bold text-primary mb-0">Приемка ГИС МТ</h6>
											<small class="text-secondary">Запрос SGTIN, загрузка данных о бренде, серии и сроке
												годности.</small>
										</div>
									</div>
									<span class="badge bg-warning-subtle text-warning border rounded-pill px-3">Честный Знак</span>
								</div>
							</div>
						</div>
					</div>
				</div>
			
			</div>
		</section>
		
		<section id="outgoing-docs" class="py-5">
			<div class="container py-4">
				
				<div class="mb-5">
					<h2 class="mainpage-text fw-semibold text-center mx-auto">
						АРМ Кассира и расходные операции
					</h2>
					<p class="text-secondary fs-5 montserrat-font text-center mx-auto mt-2 col-12 col-lg-8">
						Высокая скорость обслуживания покупателей, кассовая дисциплина по 54-ФЗ и авто-выбытие маркировки.
					</p>
				</div>
				
				<div class="p-4 p-lg-5 border border-primary border-3 rounded-4 bg-white shadow-sm mb-5">
					<div class="row align-items-center g-4">
						<div class="col-12 col-lg-7">
                  <span
		                  class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-2 montserrat-font mb-3">
                    <i class="bi bi-pc-display me-1"></i> Модуль кассира
                  </span>
							<h3 class="fw-bold text-primary montserrat-font mb-3">Рабочее место кассира (АРМ)</h3>
							<p class="text-secondary montserrat-font fs-6 lh-base mb-4">
								Единое окно для обслуживания первостольником. Система объединяет управление кассой, сканерами,
								банковским эквайрингом и автоматической расстыковкой упаковок.
							</p>
							
							<div class="row g-3">
								<div class="col-12 col-sm-6">
									<div class="d-flex align-items-center">
										<i class="bi bi-check2-square text-primary fs-4 me-2"></i>
										<span class="text-secondary montserrat-font fs-6">Продажа блистерами/долями</span>
									</div>
								</div>
								<div class="col-12 col-sm-6">
									<div class="d-flex align-items-center">
										<i class="bi bi-check2-square text-primary fs-4 me-2"></i>
										<span class="text-secondary montserrat-font fs-6">Отложенные чеки</span>
									</div>
								</div>
								<div class="col-12 col-sm-6">
									<div class="d-flex align-items-center">
										<i class="bi bi-check2-square text-primary fs-4 me-2"></i>
										<span class="text-secondary montserrat-font fs-6">Смешанная оплата (карта+нал)</span>
									</div>
								</div>
								<div class="col-12 col-sm-6">
									<div class="d-flex align-items-center">
										<i class="bi bi-check2-square text-primary fs-4 me-2"></i>
										<span class="text-secondary montserrat-font fs-6">Ручные и штрихкод-скидки</span>
									</div>
								</div>
							</div>
						</div>
						
						<div class="col-12 col-lg-5">
							<div class="p-4 bg-primary text-white rounded-4 shadow">
								<h5 class="fw-bold montserrat-font mb-3"><i class="bi bi-shield-lock me-2"></i>Кассовая дисциплина
									(54-ФЗ)</h5>
								<ul class="list-unstyled montserrat-font fs-6 lh-lg mb-0">
									<li><i class="bi bi-arrow-right-short me-1"></i> Контроль смены до 24 часов</li>
									<li><i class="bi bi-arrow-right-short me-1"></i> Формирование X- и Z-отчетов</li>
									<li><i class="bi bi-arrow-right-short me-1"></i> Внесение и выемка наличных</li>
									<li><i class="bi bi-arrow-right-short me-1"></i> Обработка ошибок печати чека</li>
								</ul>
							</div>
						</div>
					</div>
				</div>
				
				<div class="row g-4">
					
					<div class="col-12 col-md-4">
						<div class="p-4 border rounded-4 bg-white h-100 shadow-sm d-flex flex-column justify-content-between">
							<div>
								<div class="icon-square bg-info-subtle text-info rounded-3 p-3 fs-3 d-inline-flex mb-3">
									<i class="bi bi-cart-x"></i>
								</div>
								<h5 class="fw-bold text-primary montserrat-font mb-2">Выбытие в МДЛП</h5>
								<p class="text-secondary fs-6 montserrat-font mb-0">
									Автоматическая отправка сведений в ФГИС МДЛП при фиксации чека на ККТ. Поддержка отпуска по льготным
									рецептам (50% и 100%).
								</p>
							</div>
						</div>
					</div>
					
					<div class="col-12 col-md-4">
						<div class="p-4 border rounded-4 bg-white h-100 shadow-sm d-flex flex-column justify-content-between">
							<div>
								<div class="icon-square bg-primary-subtle text-primary rounded-3 p-3 fs-3 d-inline-flex mb-3">
									<i class="bi bi-truck"></i>
								</div>
								<h5 class="fw-bold text-primary montserrat-font mb-2">Расходная накладная</h5>
								<p class="text-secondary fs-6 montserrat-font mb-0">
									Реализация товаров сторонним контрагентам и межскладская отгрузка. Печать комплекта ТОРГ-12 и
									счетов-фактур.
								</p>
							</div>
						</div>
					</div>
					
					<div class="col-12 col-md-4">
						<div class="p-4 border rounded-4 bg-white h-100 shadow-sm d-flex flex-column justify-content-between">
							<div>
								<div class="icon-square bg-info-subtle text-info rounded-3 p-3 fs-3 d-inline-flex mb-3">
									<i class="bi bi-recycle"></i>
								</div>
								<h5 class="fw-bold text-primary montserrat-font mb-2">Отправка в ГИС МТ</h5>
								<p class="text-secondary fs-6 montserrat-font mb-0">Вывод из оборота БАДов и антисептиков, с последующей
									передачей данных в систему ГИС МТ.</p>
							</div>
						</div>
					</div>
				
				</div>
			
			</div>
		</section>
		
		<section id="warehouse-ops" class="py-5">
			<div class="container py-4">
				
				<div class="mb-5">
					<h2 class="mainpage-text fw-semibold text-center mx-auto">
						Складской учет и инвентаризация
					</h2>
					<p class="text-secondary fs-5 montserrat-font text-center mx-auto mt-2 col-12 col-lg-8">
						Полный контроль движения медикаментов между складами, разукомплектация упаковок и быстрый учет расхождений
						без приостановки работы аптеки.
					</p>
				</div>
				
				<div class="p-4 p-lg-5 border border-primary border-3 rounded-4 bg-white shadow-sm mb-4">
					<div class="row align-items-center g-4">
						
						<div class="col-12 col-lg-6">
                  <span
		                  class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-2 montserrat-font mb-3">
                    <i class="bi bi-clipboard-check me-1"></i> Точный учет остатков
                  </span>
							<h3 class="fw-bold text-primary montserrat-font mb-3">Инвентаризация без ошибок</h3>
							<p class="text-secondary montserrat-font fs-6 lh-base mb-4">
								Проведение плановых и внеплановых проверок остатков. Система автоматически сопоставляет фактическое
								наличие товаров с документальными остатками и помогает мгновенно списать недостачу или оприходовать
								излишки.
							</p>
							
							<div class="d-flex align-items-start mb-3">
								<i class="bi bi-check-circle-fill text-success fs-5 me-3 mt-1"></i>
								<div>
									<h6 class="fw-bold text-primary mb-1">Маркированные товары (ФГИС МДЛП)</h6>
									<p class="text-secondary fs-6 mb-0">Сканирование КИЗ сплошным потоком. Автоматический поиск
										расхождений по SGTIN и формирование «Акта списания» или «Оприходования излишков».</p>
								</div>
							</div>
							
							<div class="d-flex align-items-start">
								<i class="bi bi-check-circle-fill text-success fs-5 me-3 mt-1"></i>
								<div>
									<h6 class="fw-bold text-primary mb-1">Немаркированный ассортимент и ИМН</h6>
									<p class="text-secondary fs-6 mb-0">Автоматическое заполнение учетными остатками на выбранную дату,
										внесение фактических данных и быстрая печать сличительных ведомостей.</p>
								</div>
							</div>
						</div>
						
						<div class="col-12 col-lg-6">
							<div class="p-4 bg-primary text-white rounded-4 shadow">
								<h5 class="fw-bold montserrat-font mb-3">
									<i class="bi bi-file-earmark-pdf me-2"></i>Полный комплект описей и ведомостей
								</h5>
								<p class="fs-6 opacity-75 mb-3">
									Автоматическое формирование всех необходимых регламентированных форм при проведении инвентаризации:
								</p>
								<div class="row g-2">
									<div class="col-12">
										<div class="p-2 rounded bg-white bg-opacity-10 d-flex align-items-center">
											<i class="bi bi-file-text me-2"></i>
											<span class="fs-6">Приказ о проведении инвентаризации (состав комиссии)</span>
										</div>
									</div>
									<div class="col-12">
										<div class="p-2 rounded bg-white bg-opacity-10 d-flex align-items-center">
											<i class="bi bi-file-text me-2"></i>
											<span class="fs-6">Инвентаризационная опись и материальная ведомость</span>
										</div>
									</div>
									<div class="col-12">
										<div class="p-2 rounded bg-white bg-opacity-10 d-flex align-items-center">
											<i class="bi bi-file-text me-2"></i>
											<span class="fs-6">Акты списания и документы ввода остатков излишков</span>
										</div>
									</div>
								</div>
							</div>
						</div>
					
					</div>
				</div>
				
				<div class="mb-4">
					<h4 class="fw-semibold text-secondary montserrat-font text-center mb-4">Внутрискладское перемещение и
						синхронизация МДЛП</h4>
					
					<div class="row g-3">
						<div class="col-12 col-md-4">
							<div class="p-4 border rounded-4 bg-white h-100 position-relative shadow-sm">
								<span class="fs-1 fw-bold text-primary opacity-25 position-absolute top-0 end-0 me-3 mt-2">01</span>
								<div class="icon-square bg-primary-subtle text-primary rounded-3 p-3 fs-3 d-inline-flex mb-3">
									<i class="bi bi-arrows-move"></i>
								</div>
								<h5 class="fw-bold text-primary montserrat-font mb-2">Перемещение</h5>
								<p class="text-secondary fs-6 montserrat-font m-0">
									Выбор места хранения отправителя и получателя. Удобный подбор товаров с визуализацией остатков, серий
									и сроков годности.
								</p>
							</div>
						</div>
						
						<div class="col-12 col-md-4">
							<div class="p-4 border rounded-4 bg-white h-100 position-relative shadow-sm">
								<span class="fs-1 fw-bold text-primary opacity-25 position-absolute top-0 end-0 me-3 mt-2">02</span>
								<div class="icon-square bg-info-subtle text-info rounded-3 p-3 fs-3 d-inline-flex mb-3">
									<i class="bi bi-geo-alt-fill"></i>
								</div>
								<h5 class="fw-bold text-primary montserrat-font mb-2">Места деятельности</h5>
								<p class="text-secondary fs-6 montserrat-font m-0">
									Автоматическая передача «Уведомления о перемещении» в ФГИС МДЛП при смене адреса осуществления
									деятельности.
								</p>
							</div>
						</div>
						
						<div class="col-12 col-md-4">
							<div class="p-4 border rounded-4 bg-white h-100 position-relative shadow-sm">
								<span class="fs-1 fw-bold text-primary opacity-25 position-absolute top-0 end-0 me-3 mt-2">03</span>
								<div class="icon-square bg-primary-subtle text-primary rounded-3 p-3 fs-3 d-inline-flex mb-3">
									<i class="bi bi-printer-fill"></i>
								</div>
								<h5 class="fw-bold text-primary montserrat-font mb-2">Печать документов</h5>
								<p class="text-secondary fs-6 montserrat-font m-0">
									Формирование требований-накладных с автоматическим подставлением ответственных лиц (МОЛ) и данных
									доверенностей.
								</p>
							</div>
						</div>
					</div>
				</div>
				
				<div class="row g-4">
					
					<div class="col-12 col-md-6">
						<div class="p-4 border rounded-4 bg-white h-100 shadow-sm d-flex align-items-start">
							<div class="icon-square bg-info-subtle text-info rounded-3 p-3 fs-3 me-3 flex-shrink-0">
								<i class="bi bi-scissors"></i>
							</div>
							<div>
								<h5 class="fw-bold text-primary montserrat-font mb-2">Деление немаркированного товара</h5>
								<p class="text-secondary fs-6 montserrat-font mb-0">
									Деление вторичных упаковок на блистеры или первичные ампулы/таблетк для немаркированных товаров, с
									автоматическим пересчетом себестоимости и розничной цены за долю.
								</p>
							</div>
						</div>
					</div>
					
					<div class="col-12 col-md-6">
						<div class="p-4 border rounded-4 bg-white h-100 shadow-sm d-flex align-items-start">
							<div class="icon-square bg-primary-subtle text-primary rounded-3 p-3 fs-3 me-3 flex-shrink-0">
								<i class="bi bi-box-seam"></i>
							</div>
							<div>
								<h5 class="fw-bold text-primary montserrat-font mb-2">Списание и Утилизация</h5>
								<p class="text-secondary fs-6 montserrat-font mb-0">
									Официальное выбытие лекарственных средств по причинам боя, порчи, истечения срока годности или
									передачи на уничтожение. Автоматическое формирование «Уведомления о выводе из оборота» и «Уведомления
									о факте уничтожения» для МДЛП и ГИС МТ.
								</p>
							</div>
						</div>
					</div>
				
				</div>
			
			</div>
		</section>
		
		<section id="mobile" class="py-5">
			<div class="container">
				<div class="bg-primary text-white rounded-5 p-4 p-md-5 position-relative overflow-hidden">
					<div class="row align-items-center">
						<div class="col-lg-7">
							<span class="badge bg-white text-primary fw-bold mb-3 px-3 py-2">Бесплатный модуль в комплекте</span>
							<h3 class="fw-bold display-6 mb-3">Мобильная Аптека для ФАП и выездных точек</h3>
							<p class="text-white-50 mb-4">Автономный ARM прямо на смартфоне: сканирование камера-сканером,
								инвентаризация и формировании заявки со склада без покупки дорогих ТСД.</p>
							<a href="/products/mobile-pharmacy/" class="btn btn-light btn-lg fw-semibold text-primary">Подробнее о
								модуле</a>
						</div>
						<div class="col-lg-5 text-center mt-4 mt-lg-0">
							<i class="bi bi-phone fs-1 d-block opacity-50"></i>
							<!-- Здесь помещается mockup смартфона -->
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
					<a class="nav-link toc-item" href="#incoming-docs">Приходные</a>
					<a class="nav-link toc-item" href="#outgoing-docs">Расходные</a>
					<a class="nav-link toc-item" href="#warehouse-ops">Складские</a>
					<a class="nav-link toc-item" href="#mobile">Приложение</a>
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
				<a href="#advantages" class="btn text-start nav-link">Преимщуества</a>
				<a href="#incoming-docs" class="btn text-start nav-link">Приходные</a>
				<a href="#outgoing-docs" class="btn text-start nav-link">Расходные</a>
				<a href="#warehouse-ops" class="btn text-start nav-link">Складские</a>
				<a href="#mobile" class="btn text-start nav-link">Приложение</a>
			</nav>
		</div>
	</div>

@endsection