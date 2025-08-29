<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>CNTT - ĐẠI HỌC CÔNG NGHIỆP VIỆT - HUNG</title>
    {{-- <title>{{ config('app.name', 'Bệnh viện Hữu Nghị Việt Tiệp') }}</title> --}}

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"
        rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/js/app.js', 'resources/css/app.css'])
    <script type="text/javascript" src="/assets/vendor/ckeditor5/build/ckeditor.js"></script>
    @stack('header-scripts')
    @livewireStyles
    @livewireScripts
</head>

<body>
    <div id="app">
        @include('layouts._app-header')

        <main class="pb-8">
            @yield('content')
        </main>

        @include('layouts._app-footer')

    </div>
    @stack('scripts')
</body>

</html>
