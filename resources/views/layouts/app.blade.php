<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kasir Beras') - Sistem Kasir Toko Beras</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>
<div class="d-flex">
    @include('layouts.partials.sidebar')

    <div class="rice-main-wrapper">
        @include('layouts.partials.navbar')

        <main class="p-3 p-md-4 flex-grow-1">
            @include('layouts.partials.notification')
            @yield('content')
        </main>
    </div>
</div>

@stack('scripts')
</body>
</html>
