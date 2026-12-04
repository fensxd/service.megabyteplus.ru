const lenis = new Lenis({
  duration: 1,
  easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)), // кривая анимации
  direction: 'vertical',
  gestureDirection: 'vertical',
  smooth: true,
  mouseMultiplier: 1,
})
function raf(time) {
  lenis.raf(time)
  requestAnimationFrame(raf)
}
requestAnimationFrame(raf)


let msnryInstances = [];
document.addEventListener('alpine:init', () => {
  Alpine.store('calc', {
    appType: 'bolnitsa',
    isAnnual: true,
    tier: 't1',
    isPlatform: false,
    isLicenses: false,
    seats: 1,

    displayedPrice: 0,
    displayedSubTotal: 11621,
    displayedOneTimeTotal: 0,
    displayedGrandTotal: 0,

    prices: {
      bolnitsa: {
        t1: {
          name: 'Тариф "Минимальный"',
          points: '1 точка',
          hours: 5,
          price: 13671.88,
          updates: '1 раз в месяц'
        },
        t2: {
          name: 'Тариф "Максимальный"',
          points: 'От 2 до 10 точек',
          hours: 15,
          price: 19953.13,
          updates: 'Еженедельно'
        },
        t3: {
          name: 'Тариф "Максимальный+"',
          points: 'От 11 до 20 точек',
          hours: 18,
          price: 24640.63,
          updates: 'Еженедельно'
        },
        t4: {
          name: 'Тариф "Максимальный++"',
          points: 'От 21 до 30 точек',
          hours: 20,
          price: 29328.13,
          updates: 'Еженедельно'
        },
        t5: {
          name: 'Тариф "Максимальный 3+"',
          points: 'От 31 до 40 точек',
          hours: 23,
          price: 34015.63,
          updates: 'Еженедельно'
        },
        t6: {
          name: 'Тариф "Максимальный 4+"',
          points: 'От 41 до 50 точек',
          hours: 25,
          price: 40265.63,
          updates: 'Еженедельно'
        }
      },
      apteka: {
        t1: {
          name: 'Тариф "Минимальный"',
          points: '1 точка с ККМ',
          hours: 5,
          price: 11839.06,
          updates: 'Еженедельно'
        },
        t2: {
          name: 'Тариф "Максимальный"',
          points: 'От 2 до 10 точек',
          hours: 15,
          price: 19921.88,
          updates: 'Еженедельно'
        },
        t3: {
          name: 'Тариф "Максимальный+"',
          points: 'От 11 до 20 точек',
          hours: 18,
          price: 24609.38,
          updates: 'Еженедельно'
        },
        t4: {
          name: 'Тариф "Максимальный++"',
          points: 'От 21 до 30 точек',
          hours: 20,
          price: 29296.88,
          updates: 'Еженедельно'
        },
        t5: {
          name: 'Тариф "МАКСИМАЛЬНЫЙ 3+"',
          points: 'От 31 до 40 точек',
          hours: 23,
          price: 33984.38,
          updates: 'Еженедельно'
        },
        t6: {
          name: 'Тариф "МАКСИМАЛЬНЫЙ 4+"',
          points: 'От 41 до 50 точек',
          hours: 25,
          price: 40234.38,
          updates: 'Еженедельно'
        }
      }
    },
    packages: [{
      seats: 50,
      price: 274300
    },
    {
      seats: 20,
      price: 114300
    },
    {
      seats: 10,
      price: 60900
    },
    {
      seats: 5,
      price: 31800
    },
    {
      seats: 1,
      price: 9400
    }
    ],

    get thumbPosition() {
      const min = 1;
      const max = 50;
      return ((this.seats - min) / (max - min)) * 100;
    },

    get totalLicensePrice() {
      let remaining = this.seats;
      let sum = 0;

      for (let pkg of this.packages) {
        if (remaining >= pkg.seats) {
          let count = Math.floor(remaining / pkg.seats);
          sum += count * pkg.price;
          remaining -= count * pkg.seats;
        }
      }
      return sum;
    },

    get currentTiers() {
      return this.prices[this.appType];
    },
    get currentData() {
      return this.prices[this.appType][this.tier] || this.prices[this.appType]['t1'];
    },

    get targetPrice() {
      return this.isAnnual ? this.currentData.price * 0.85 : this.currentData.price;
    },
    get targetTotal() {
      return this.targetPrice * 12;
    },
    get targetSubTotal() {
      return this.isAnnual ? this.targetPrice * 12 : this.targetPrice;
    },
    get targetOneTimeTotal() {
      let total = 0;
      if (this.isPlatform) total += 20100;
      if (this.isLicenses) total += this.totalLicensePrice;
      return total;
    },
    get targetGrandTotal() {
      return this.targetSubTotal + this.targetOneTimeTotal;
    },

    formatPrice(val) {
      return Math.round(val).toLocaleString('ru-RU');
    },

    animateValue(prop, start, end, duration) {
      if (start === end) return;
      let startTimestamp = null;

      const step = (timestamp) => {
        if (!startTimestamp) startTimestamp = timestamp;
        const progress = Math.min((timestamp - startTimestamp) / duration, 1);
        const easeProgress = 1 - Math.pow(1 - progress, 4);

        this[prop] = start + (end - start) * easeProgress;

        if (progress < 1) {
          window.requestAnimationFrame(step);
        } else {
          this[prop] = end;
        }
      };
      window.requestAnimationFrame(step);
    }
  });

  Alpine.data('pricingCalculator', () => ({
    init() {
      const store = this.$store.calc;

      this.$nextTick(() => {
        store.displayedPrice = store.targetPrice;
        store.displayedSubTotal = store.targetSubTotal;
        store.displayedOneTimeTotal = store.targetOneTimeTotal;
        store.displayedGrandTotal = store.targetGrandTotal;
      });

      this.$watch('$store.calc.targetPrice', (n, o) => store.animateValue('displayedPrice', o, n, 450));
      this.$watch('$store.calc.targetSubTotal', (n, o) => store.animateValue('displayedSubTotal', o, n, 450));
      this.$watch('$store.calc.targetOneTimeTotal', (n, o) => store.animateValue('displayedOneTimeTotal', o, n, 450));
      this.$watch('$store.calc.targetGrandTotal', (n, o) => store.animateValue('displayedGrandTotal', o, n, 450));
    }
  }));

  Alpine.store('router', {
    loading: false,
    async navigate(url) {
      if (window.location.href === url) return;
      this.loading = true;

      try {
        const response = await fetch(url);
        if (!response.ok) throw new Error(`HTTP error: ${response.status}`);

        const htmlText = await response.text();
        const parser = new DOMParser();
        const newDoc = parser.parseFromString(htmlText, 'text/html');

        const newMain = newDoc.querySelector('main');
        const newTitle = newDoc.title;

        if (!newMain) {
          window.location.href = url;
          return;
        }

        const updateDOM = () => {
          const currentMain = document.querySelector('main');
          const currentToc = document.querySelector('aside');

          const newToc = newDoc.querySelector('aside');

          if (currentMain && newMain) {
            currentMain.innerHTML = newMain.innerHTML;
          }

          if (currentToc && newToc) {
            currentToc.innerHTML = newToc.innerHTML;
          } else if (!currentToc && newToc) {
            document.querySelector('.page-grid')?.appendChild(newToc.cloneNode(true));
          } else if (currentToc && !newToc) {
            currentToc.remove();
          }

          document.title = newTitle;
          history.pushState({}, '', url);

          this.reinitLibraries();
        };

        if ('startViewTransition' in document) {
          const transition = document.startViewTransition(() => updateDOM());
          await transition.finished;
        } else {
          const currentMain = document.querySelector('main');
          if (currentMain) {
            currentMain.classList.add('main-fallback-transition', 'is-exiting');
            await new Promise((resolve) => setTimeout(resolve, 180));

            updateDOM();

            currentMain.classList.remove('is-exiting');
            currentMain.classList.add('is-entering');

            requestAnimationFrame(() => {
              currentMain.classList.remove('is-entering');
            });
          } else {
            updateDOM();
          }
        }

      } catch (err) {
        console.error('Ошибка загрузки страницы:', err);
        window.location.href = url;
      } finally {
        this.loading = false;
      }
    },

    reinitLibraries() {
      if (window.lenis) {
        lenis.scrollTo({
          top: 0,
          behavior: 'smooth'
        });
      }

      if (typeof Fancybox !== 'undefined') {
        Fancybox.unbind('[data-fancybox]');
        Fancybox.bind('[data-fancybox]');
      }

      if (window.Alpine) {
        Alpine.initTree(document.querySelector('main'));
      }

      if (typeof initDaData === 'function') {
        initDaData();
      }

      if (typeof Fancybox !== 'undefined') {
        Fancybox.unbind('[data-fancybox]');
        Fancybox.bind('[data-fancybox]');
      }

      if (typeof window.initCarousels === 'function') {
        window.initCarousels();
      }
    }

  });
});

    let carouselInstance = null;
    function initCarousel() {
      const carouselContainer = document.querySelector('.my-carousel');
      if (!carouselContainer) return;

      if (carouselInstance) {
        carouselInstance.destroy(true, true);
        carouselInstance = null;
      }

      carouselInstance = new Swiper(carouselContainer, {
        slidesPerView: 1,
        spaceBetween: 20,
      });
    }

document.addEventListener('click', (e) => {
  const link = e.target.closest('a[href]');
  if (!link) return;

  const href = link.getAttribute('href');

  if (
    !href ||
    href.startsWith('#') ||
    href.startsWith('javascript:') ||
    href.startsWith('tel:') ||
    href.startsWith('mailto:') ||
    link.target === '_blank' ||
    link.hasAttribute('data-no-transition') ||
    link.origin !== window.location.origin
  ) {
    return;
  }

  e.preventDefault();
  Alpine.store('router').navigate(href);
});

window.addEventListener('popstate', () => {
  Alpine.store('router').navigate(window.location.href);
});


function openLeadModalWithTariff(data = null) {
  const card = document.getElementById('tariffSummaryCard');
  const modalEl = document.getElementById('leadModal');
  const modal = bootstrap.Modal.getOrCreateInstance(modalEl);

  if (data && data.title) {
    document.getElementById('summaryTitle').textContent = data.title;
    document.getElementById('summaryPrice').textContent = data.price + ' ₽';
    if (data.annual) {
      document.getElementById('annualPrice').classList.remove('d-none');
    } else {
      document.getElementById('annualPrice').classList.add('d-none');
    }
    document.getElementById('summaryDetails').textContent = 'Условия: ' + (data.terms);

    document.getElementById('inputTariffName').value = data.title;
    document.getElementById('inputTariffPrice').value = data.price;
    document.getElementById('inputTariffTerms').value = data.terms || '';

    card.classList.remove('d-none');
  } else {
    card.classList.add('d-none');
    document.getElementById('annualPrice').classList.add('d-none');
    document.getElementById('inputTariffName').value = '';
    document.getElementById('inputTariffPrice').value = '';
    document.getElementById('inputTariffTerms').value = '';
  }

  modal.show();
}

function integrationsApp() {
  return {
    filter: 'mis',
    selectedMis: null,

    integrations: [{
      id: 'rt-mis',
      name: 'РТ МИС (Ростелеком)',
      category: 'mis',
      ready: true,
      status: 'Готовый шлюз',
      protocol: 'REST / SOAP',
      type: 'Региональная МИС',
      description: 'Полная синхронизация назначений и списков медикаментов с региональным контуром.',
      inFlow: '<li>Электронные листы назначений врачей</li><li>Справочники отделений и палат</li><li>Данные пациентов</li>',
      outFlow: '<li>Статусы выбытия и списания лекарств</li><li>Остатки на складах аптек ЛПУ</li><li>Данные о просроченных партиях</li>'
    },
    {
      id: 'baikal-mis',
      name: 'МИС «Байкал»',
      category: 'mis',
      ready: true,
      status: 'Готовый модуль',
      protocol: 'REST / SOAP',
      type: 'Медицинская система',
      description: 'МИС «Байкал» получает остатки медикаментов, отправляет документы выдач пациентам. Обмен по протоколу http',
      inFlow: '<li>Обезличенные выдачи пациентам отделений</li>',
      outFlow: '<li>Статусы выбытия и списания лекарств</li><li>Остатки на складах аптек ЛПУ</li><li>Данные о просроченных партиях</li>'
    },
    {
      id: 'kvazar-mis',
      name: 'МИС «Квазар»',
      category: 'mis',
      ready: true,
      status: 'Готовый модуль',
      protocol: 'Файл',
      type: 'Медицинская система',
      description: 'МИС «Квазар» получает остатки медикаментов. Обмен через файлы',
      inFlow: '<li>Нет</li>',
      outFlow: '<li>Остатки на складах аптек ЛПУ</li>'
    },
    {
      id: 'samson-mis',
      name: 'МИС «Самсон»',
      category: 'mis',
      ready: true,
      status: 'Готовый модуль',
      protocol: 'Файл',
      type: 'Медицинская система',
      description: 'МИС «Самсон» получает остатки медикаментов. Обмен через файлы',
      inFlow: '<li>Нет</li>',
      outFlow: '<li>Остатки на складах аптек ЛПУ</li>'
    },
    {
      id: 'vladivostok-mis',
      name: 'МИС «Владивосток»',
      category: 'mis',
      ready: true,
      status: 'Готовый модуль',
      protocol: 'Файл',
      type: 'Медицинская система',
      description: 'МИС «Владивосток» получает остатки медикаментов. Обмен через файлы',
      inFlow: '<li>Нет</li>',
      outFlow: '<li>Остатки на складах аптек ЛПУ</li>'
    },
    {
      id: 'custom-mis',
      name: 'Самописная / Собственная МИС',
      category: 'mis',
      ready: false,
      status: 'Адаптация 3-5 дней',
      protocol: 'Custom REST/SQL',
      type: 'Специфическая БД',
      description: 'Создание индивидуального коннектора под любую СУБД (PostgreSQL, MS SQL, Oracle).',
      inFlow: '<li>Адаптируется под ваши таблицы/JSON</li>',
      outFlow: '<li>Формируется согласно вашему ТЗ</li>'
    },
    {
      id: 'mdlp',
      name: 'ФГИС МДЛП (Честный Знак)',
      category: 'gos',
      ready: true,
      status: 'Шлюз',
      protocol: 'Direct API',
      type: 'Гос. маркировка',
      description: 'Автоматическая отправка уведомлений о приемке, перемещении и выбытии DataMatrix.',
      inFlow: '<li>Статусы кодов маркировки</li><li>Входящие уведомления от поставщиков</li>',
      outFlow: '<li>Акты приемки и расхождения</li><li>Сведения о выбытии через Регистратор Выбытия</li>'
    },
    {
      id: 'krasnoyarsk-miac',
      name: 'МИАЦ Красноярского края',
      category: 'gos',
      ready: true,
      status: 'Шлюз',
      protocol: 'Файл',
      type: 'Мединцинский Информационно-Аналитический Центр',
      description: 'МИАЦ Красноярского края получает остатки медикаментов.Обмен через файлы',
      inFlow: '<li>Нет</li>',
      outFlow: '<li>Остатки на складах аптек ЛПУ</li>'
    },
    {
      id: 'altai-miac',
      name: 'МИАЦ Алтайского края',
      category: 'gos',
      ready: true,
      status: 'Шлюз',
      protocol: 'Файл',
      type: 'Мединцинский Информационно-Аналитический Центр',
      description: 'МИАЦ Алтайского края получает остатки медикаментов. Обмен через файлы',
      inFlow: '<li>Нет</li>',
      outFlow: '<li>Остатки на складах аптек ЛПУ</li>'
    },
    {
      id: 'krasnodar-miac',
      name: 'МИАЦ Краснодарского края',
      category: 'gos',
      ready: true,
      status: 'Шлюз',
      protocol: 'Файл',
      type: 'Мединцинский Информационно-Аналитический Центр',
      description: 'МИАЦ Краснодарского края получает остатки медикаментов. Обмен через файлы',
      inFlow: '<li>Нет</li>',
      outFlow: '<li>Остатки на складах</li>'
    },
    {
      id: 'mols',
      name: 'Росздравнадзор МОЛС',
      category: 'gos',
      ready: true,
      status: 'Шлюз',
      protocol: 'Файл',
      type: 'Отчетность',
      description: 'Веб сайт Росздравнадзор МОЛС получает остатки жизненно-важных медикаментов. Обмен через файлы',
      inFlow: '<li>Нет</li>',
      outFlow: '<li>Остатки жизненно-важных медикаментов на складах</li>'
    },
    {
      id: 'tattechmed',
      name: 'ГУП «Таттехмедфарм»',
      category: 'gos',
      ready: true,
      status: 'Шлюз',
      protocol: 'Direct API',
      type: 'Отчетность',
      description: 'ГУП «Таттехмедфарм» отправляет информацию по закупкам медикаментов (электронные накладные)',
      inFlow: '<li>информацию по закупкам медикаментов (электронные накладные)</li>',
      outFlow: '<li>Нет</li>'
    },
    {
      id: '1cbgu2',
      name: '1С:БГУ 2.0',
      category: 'acc',
      ready: true,
      status: 'Поддержка',
      protocol: 'Файл',
      type: 'Бухгалтерский учет',
      description: '"1С Бухгалтерия государственного учреждения" принимает информацию об обороте всех медикаментов и товаров',
      inFlow: '<li>Нет</li>',
      outFlow: '<li>Документы ВводОстатков, ПриходнаяНакладная, Перемещение, Спасание, ВозвратПоставщику, ВыдачаПациетам и другие</li>'
    },
    {
      id: '1cprof',
      name: '1С:Бухгалтерия 8.3 Проф',
      category: 'acc',
      ready: true,
      status: 'Поддержка',
      protocol: 'Файл',
      type: 'Бухгалтерский учет',
      description: '"1С Бухгалтерия" принимает информацию об обороте всех медикаментов и товаров',
      inFlow: '<li>Нет</li>',
      outFlow: '<li>Документы ВводОстатков, ПриходнаяНакладная, Перемещение, Спасание, ВозвратПоставщику, ВыдачаПациетам и другие</li>'
    },
    {
      id: 'rjdb',
      name: 'Бухгалтерия РЖД',
      category: 'acc',
      ready: true,
      status: 'Поддержка',
      protocol: 'Файл',
      type: 'Бухгалтерский учет',
      description: '"Бухгалтерия для РЖД" принимает информацию об обороте всех медикаментов и товаров',
      inFlow: '<li>Нет</li>',
      outFlow: '<li>Документы ВводОстатков, ПриходнаяНакладная, Перемещение, Спасание, ВозвратПоставщику, ВыдачаПациетам и другие</li>'
    },
    {
      id: 'bgutyva',
      name: 'БГУ «Смета» (Тыва)',
      category: 'acc',
      ready: true,
      status: 'Поддержка',
      protocol: 'API ???',
      type: 'Бухгалтерский учет',
      description: 'Система бухгалтерского учета «Смета» принимает информацию об обороте всех медикаментов и товаров',
      inFlow: '<li>Нет</li>',
      outFlow: '<li>Документы ВводОстатков, ПриходнаяНакладная, Перемещение, Спасание, ВозвратПоставщику, ВыдачаПациетам и другие</li>'
    }
    ],

    get filteredIntegrations() {
      if (this.filter === 'all') return this.integrations;
      return this.integrations.filter(i => i.category === this.filter);
    },

    selectMis(item) {
      this.selectedMis = this.selectedMis?.id === item.id ? null : item;
    }
  }
}


document.addEventListener('DOMContentLoaded', function () {
  const DADATA_TOKEN = "2d4fd864004c7bad26d8dd2a27c99d3174c9fe94";

  const phoneInput = document.getElementById('clientPhone');
  Inputmask({
    mask: '+7 (999) 999-99-99',
    placeholder: '_',
    clearIncomplete: true,
    showMaskOnHover: false
  }).mask(phoneInput);

  $("#clientCompany").suggestions({
    token: DADATA_TOKEN,
    type: "PARTY",
    count: 5,

    formatSelected: function (suggestion) {
      return suggestion.value;
    },

    onSelect: function (suggestion) {
      if (suggestion.data.inn) {
        document.getElementById('clientInn').value = suggestion.data.inn;
      }

      const nameInput = document.getElementById('clientName');
      if (!nameInput.value && suggestion.data.management && suggestion.data.management.name) {
        nameInput.value = suggestion.data.management.name;
      }
    }
  });

  const form = document.getElementById('leadModalForm');

  form.addEventListener('submit', function (event) {
    if (!form.checkValidity()) {
      event.preventDefault();
      event.stopPropagation();
    } else {
      event.preventDefault();

      const formData = new FormData(form);
      console.log('Данные для отправки:', Object.fromEntries(formData));

      // AJAX к PHP и запись в crm
    }

    form.classList.add('was-validated');
  }, false);
});

/*
document.addEventListener('DOMContentLoaded', function () {
  const grids = document.querySelectorAll('.masonry-grid');

  grids.forEach(grid => {
    const msnry = new Masonry(grid, {
      itemSelector: '.grid-item',
      percentPosition: true,
      transitionDuration: '0.2s'
    });

    grid.addEventListener('shown.bs.collapse', () => msnry.layout());
    grid.addEventListener('hidden.bs.collapse', () => msnry.layout());
  });
});
*/

document.addEventListener('DOMContentLoaded', () => {
  const copyRows = document.querySelectorAll('.copy-row');

  copyRows.forEach(row => {
    row.addEventListener('click', function () {
      const targetEl = this.querySelector('.copy-target');

      if (targetEl) {
        const textToCopy = targetEl.textContent.trim();

        navigator.clipboard.writeText(textToCopy).then(() => {
          this.classList.add('table-success');
          setTimeout(() => {
            this.classList.remove('table-success');
          }, 800);
        }).catch(err => {
          console.error('Ошибка копирования: ', err);
        });
      }
    });
  });
});

document.addEventListener('DOMContentLoaded', () => {
  const scrollBtn = document.getElementById('scrollupbutton');

  if (!scrollBtn) return;

  window.addEventListener('scroll', () => {
    if (window.scrollY > 300) {
      scrollBtn.classList.add('is-visible');
    } else {
      scrollBtn.classList.remove('is-visible');
    }
  }, { passive: true });

  scrollBtn.addEventListener('click', () => {
    if (window.lenis) {
      lenis.scrollTo(0);
    } else {
      lenis.scrollTo({
        top: 0,
        behavior: 'smooth'
      });
    }
  });
});