<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Dashboard</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Tailwind, Feather Icons e Chart.js -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/feather-icons"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-100 text-gray-900">
    <div class="grid grid-cols-5 grid-rows-8 gap-2 p-4 min-h-screen">
        @yield('content')
    </div>

    <!-- Feather icons render -->
    <script src="https://unpkg.com/feather-icons"></script>
    <script>feather.replace()</script>
    <!-- Importação dos scripts de graficos -->
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="{{ asset('scripts/dashboard.js') }}"></script>
    <script src="{{ asset('scripts/metas.js') }}"></script>

    <!-- Ativar os ícones do Feather -->
    <script>
        feather.replace()
    </script>
</body>
</html>
