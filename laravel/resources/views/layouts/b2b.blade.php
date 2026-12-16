<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="utf-8">
    <title>@yield('title', $seo['title'] ?? '| Мегабайт Плюс')</title>
    <meta name="description"
          content="@yield('meta_description', $seo['description'] ?? 'Учет медикаментов в больницах и аптеках. Интеграция с Честным ЗНАКом.')">
    <meta name="robots" content="noindex">
    <link rel="canonical" href="{{ url()->current() }}"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <meta property="og:locale" content="ru_RU">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Мегабайт Плюс">
    <meta property="og:title" content="@yield('title', $seo['title'] ?? 'Мегабайт Плюс')">
    <meta property="og:description"
          content="@yield('meta_description', $seo['description'] ?? 'Учет медикаментов в больницах и аптеках. Интеграция с Честным ЗНАКом.')">
    <meta property="og:url" content="{{ url()->current() }}">
    @php
        $ogIMG = !empty($seo['og_image']) ? Storage::disk('public')->url($seo['og_image']) : asset('storage/img/default-og.png')
    @endphp
    <meta property="og:image" content="@yield('og_image', $ogIMG)">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">

    <link rel="stylesheet" href="https://service.megabyteplus.ru/storage/css/main.css">
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Rubik:ital,wght@0,300..900;1,300..900&display=swap">
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/suggestions-jquery@22.6.0/dist/css/suggestions.min.css"></link>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/carousel/carousel.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/carousel/carousel.thumbs.css">


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/lenis@1.3.26/dist/lenis.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/suggestions-jquery@22.6.0/dist/js/jquery.suggestions.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/inputmask@5.0.8/dist/inputmask.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/masonry-layout@4.2.2/dist/masonry.pkgd.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.14.9/dist/cdn.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.9/dist/cdn.min.js" defer></script>

    <script src="https://service.megabyteplus.ru/storage/js/main.js"></script>

    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('title', 'MegabytePlus - Программные решения')">
    <meta property="og:description"
          content="@yield('meta_description', 'Учет медикаментов в больницах и аптеках. Интеграция с Честным ЗНАКом.')">
    <meta property="og:image" content="@yield('og_image', '')">
    <meta property="og:url" content="{{ url()->current() }}">
</head>

<body class="d-flex flex-column flex-nowrap min-vh-100 mx-auto bg-primary bg-opacity-75">

<x-layout.header/>

<div class="curtain-wrapper">

    <x-layout.hero/>

    <div class="page-grid position-relative main-overlap mx-auto z-3"
         style="max-width: 110rem; background: #fff !important;">
        <div class="blank-grid-sidebar" style="grid-area: blank;"></div>

        <div id="page-loader" x-data x-bind:class="$store.router.loading ? 'is-active' : ''">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="visually-hidden">Загрузка страницы...</span>
            </div>
        </div>

        @yield('content')

    </div>
</div>

<x-layout.footer/>
<x-layout.buttons/>
<x-layout.modals/>

<script type="module">
    import {
        Fancybox
    } from "https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.esm.js";
    import {
        Carousel
    } from "https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/carousel/carousel.esm.js";
    import {
        Autoplay
    } from "https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/carousel/carousel.autoplay.esm.js";
    import {
        Thumbs
    } from "https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/carousel/carousel.thumbs.esm.js";

    let carouselInstances = [];

    window.initCarousels = function () {
        carouselInstances.forEach(instance => {
            if (instance && typeof instance.destroy === 'function') {
                instance.destroy();
            }
        });
        carouselInstances = [];

        const container = document.getElementById("myCarousel");
        if (container) {
            new Carousel(container, {
                Autoplay: {
                    timeout: 3000,
                    showProgress: false
                },
                Thumbs: {
                    type: "modern"
                }
            }, {
                Autoplay
            });
        }

        const mobileContainer = document.getElementById("mobileCarousel");
        if (mobileContainer) {
            new Carousel(mobileContainer, {
                Autoplay: {
                    timeout: 3000,
                    showProgress: false
                },
                Thumbs: {
                    type: "modern"
                }
            }, {
                Autoplay
            });
        }

        const rcisContainer = document.getElementById('rcisCarousel');
        if (rcisContainer) {
            const rcisInstance = new Carousel(rcisContainer, {
                infinite: true,
                Autoplay: {
                    timeout: 3000,
                    showProgress: true,
                },
                Thumbs: {
                    type: "modern"
                }
            }, {Autoplay, Thumbs});

            carouselInstances.push(rcisInstance);
        }

        const patentcontainer = document.getElementById("patentCarousel");
        if (patentcontainer) {
            new Carousel(patentcontainer, {
                infinite: true,
                Autoplay: {
                    timeout: 3500,
                    showProgress: true,
                },
                Thumbs: {
                    type: "modern"
                }
            }, {Autoplay, Thumbs});
        }
    };

    window.Fancybox = Fancybox;

    document.addEventListener('DOMContentLoaded', () => {
        window.initCarousels();
    });
</script>
</body>

</html>
