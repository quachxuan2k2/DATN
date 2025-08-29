<?php
// $menuBuilderView = new App\View\Components\MenuBuilder();
?>
<x-filament-panels::page>
    {{-- @if (Auth::check() && Auth::user()->role_id === 1)
        {!! $menuBuilderView->render() !!}
    @else
        <!-- Hiển thị thông báo nếu không có quyền -->
        <p class="text-red-500">Bạn không có quyền truy cập vào menu này.</p>
    @endif --}}

    {{-- @push('scripts')
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"
            integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
        @if (Auth::check() && Auth::user()->role_id === 1)
            {!! $menuBuilderView->scripts() !!}
        @endif
    @endpush --}}
</x-filament-panels::page>
