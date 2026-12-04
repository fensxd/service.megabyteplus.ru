<header class="sticky-top py-3" x-data="{ menuOpen: false }">
	<div style="max-width: 75rem;" class="container">
		
		<div
				class="browser-mockup px-3 py-2 px-sm-4 py-sm-3 d-flex flex-nowrap align-items-center justify-content-between shadow-sm bg-white border-0 nav-slide-transition"
				style="border-radius: 1rem !important; box-shadow: 0 10px 30px rgba(33, 121, 204, 0.08) !important; min-height: 62px;">
			
			<div class="d-flex align-items-center nav-slide-transition overflow-hidden flex-shrink-0"
			     :style="menuOpen ? 'width: 0px; opacity: 0; margin-right: 0;' : 'width: auto; opacity: 1;'">
				<a class="text-decoration-none" href="/">
					<div class="d-none d-lg-block fs-2 text-decoration-none text-primary"
					     style="font-family: 'Neopixel', sans-serif">мегабайт плюс
					</div>
					<img src="https://megabyteplus.ru/upload/moblogo.svg" alt="MegabytePlus" class="d-block d-lg-none">
				</a>
			</div>
			
			<nav class="d-none d-lg-flex align-items-center mx-auto gap-4 m-0 flex-shrink-0">
				<li class="nav-item dropdown">
					<a class="nav-link dropdown-toggle text-decoration-none text-dark fw-medium" href="#" role="button"
					   data-bs-toggle="dropdown" data-bs-target="#productDropdown" aria-expanded="false">
						Продукты
					</a>
					<ul id="productDropdown" class="dropdown-menu">
						<li><a class="dropdown-item" href="/services/bolnitsa/">Учет медикаментов в больницах</a></li>
						<li><a class="dropdown-item" href="/services/apteka/">Учет медикаментов в аптеках</a></li>
						<li><a class="dropdown-item" href="/services/mobile/">Мобильная аптека</a></li>
					</ul>
				</li>
				<a href="/cert/" class="text-decoration-none text-dark fw-medium">Сертификация</a>
				<a href="/price/" class="text-decoration-none text-dark fw-medium">Прайс</a>
				<a href="/media/" class="text-decoration-none text-dark fw-medium">Галерея</a>
			</nav>
			
			<button class="btn btn-primary d-none d-sm-block nav-slide-transition overflow-hidden flex-shrink-0"
			        data-bs-toggle="modal" data-bs-target="#leadModal"
			        style="white-space: nowrap;"
			        :class="!menuOpen ? 'ms-auto' : ''"
			        :style="menuOpen ? 'width: 0px; opacity: 0; padding: 0 !important; margin: 0 !important; border: 0 !important;' : 'width: 160px; opacity: 1;'">
				Оставить заявку
			</button>
			
			<button
					class="btn btn-primary d-block d-sm-none nav-slide-transition rounded-circle flex-shrink-0 overflow-hidden p-0 border-0"
					data-bs-toggle="modal" data-bs-target="#leadModal"
					:class="!menuOpen ? 'ms-auto me-2' : ''"
					:style="menuOpen ? 'width: 0px; height: 44px; opacity: 0; margin: 0 !important;' : 'width: 44px; height: 44px; opacity: 1;'">
				<i class="bi bi-telephone-fill fs-6"></i>
			</button>
			
			<button type="button"
			        class="d-block d-lg-none btn btn-primary nav-slide-transition rounded-circle p-0 border-0 flex-shrink-0 d-flex justify-content-center align-items-center"
			        style="width: 44px; height: 44px; z-index: 10;"
			        @click="menuOpen = !menuOpen">
				<i x-show="!menuOpen" class="bi bi-list fs-4"></i>
				<span x-show="menuOpen" class="fs-5" x-cloak>✕</span>
			</button>
			
			<nav class="d-flex d-lg-none align-items-center hide-scrollbar nav-slide-transition overflow-auto"
			     style="white-space: nowrap; height: 44px;"
			     :style="menuOpen ? 'width: 100%; opacity: 1; margin-left: 1.25rem; flex-grow: 1;' : 'width: 0px; opacity: 0; margin-left: 0px; flex-grow: 0; pointer-events: none; display: none !important;'">
				<li class="nav-item dropdown">
					<a class="nav-link-mobile text-decoration-none text-dark fw-medium me-3 dropdown-toggle" href="#"
					   role="button" data-bs-toggle="dropdown" data-bs-target="#productDropdownMobile" aria-expanded="false"
					   data-bs-popper-config='{"strategy":"fixed"}'>
						Продукты
					</a>
					<ul id="productDropdownMobile" class="dropdown-menu" style="z-index: 1050 !important">
						<li><a class="dropdown-item" href="/services/bolnitsa/">Учет медикаментов в больницах</a></li>
						<li><a class="dropdown-item" href="/services/apteka/">Учет медикаментов в аптеках</a></li>
						<li><a class="dropdown-item" href="/services/mobile/">Мобильная аптека</a></li>
					</ul>
				</li>
				<a href="/cert/" class="nav-link-mobile text-decoration-none text-dark fw-medium me-3">Сертификация</a>
				<a href="/price/" class="nav-link-mobile text-decoration-none text-dark fw-medium me-3">Прайс</a>
				<a href="/media/" class="nav-link-mobile text-decoration-none text-dark fw-medium me-3">Галлерея</a>
			</nav>
		
		</div>
	</div>
</header>