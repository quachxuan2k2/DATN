<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Đại Học Công Nghiệp Việt-Hung - Admin</title>
    {{-- <title>{{ config('app.name', 'Bệnh viện Hữu Nghị Việt Tiệp') }}</title> --}}

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"
        rel="stylesheet">
    @vite(['resources/js/app.js', 'resources/css/app.css'])
    {{-- <script src="/assets/vendor/ckeditor5/build/ckeditor.js"></script> --}}
    @stack('headerScripts')
</head>

<body>
    <div>
        @include('layouts._auth-header')
        <div class="h-screen bg-slate-50 pt-[70px]">
            @include('layouts._auth-side-navi')
            <main class="ml-60 flex-1 bg-slate-50 px-4 pt-10">

                @isset($headerTitle)
                    <x-admin.card class="mb-4">
                        <div class="flex items-center justify-between">
                            <h2 class="text-2xl font-medium"> {{ $headerTitle }}</h2>

                            @isset($actions)
                                <div class="flex flex-row gap-x-2">
                                    {{ $actions }}
                                </div>
                            @endisset
                        </div>
                    </x-admin.card>
                @endisset

                {{ $slot }}
            </main>

            <x-notification.flash-notification></x-notification.flash-notification>
            {{-- @include('layouts._auth-footer') --}}
        </div>
    </div>
    @stack('scripts')
</body>

</html>
