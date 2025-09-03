<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projeto Estudo @yield('title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>
    @include('layout.header')
    <div class="page-content">
        <div class="content">
            @yield('content')
        </div>
    </div>
    @stack('modals')
    @include('layout.footer')
    @stack('scripts')
</body>
</html>