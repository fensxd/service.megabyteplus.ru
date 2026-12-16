<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Справочная система | Мегабайт плюс')</title>

    <link rel="canonical" href="{{ url()->current() }}"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.14.9/dist/cdn.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.9/dist/cdn.min.js" defer></script>
</head>

<body class="bg-gray-50 text-gray-900 font-sans antialiased">

<header class="bg-white border-b border-gray-200 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center">
        <a href="{{ route('pharmacies.index') }}" class="flex items-center gap-2 font-bold text-xl text-primary-600">
            <span>Справочная система</span>
        </a>
    </div>
</header>

<main class="max-w-7xl mx-auto px-4 py-6">
    @yield('content')
</main>

<footer class="bg-white border-t py-4 text-center text-xs text-gray-500">
    © {{ date('Y') }} Мегабайт Плюс. Справочная система лекарственных средств.
</footer>
</body>
</html>
