<?php
$menuBuilderView = new App\View\Components\MenuBuilder();
?>
<x-admin-layout>
    {!! $menuBuilderView->render() !!}
    @push('scripts')
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"
            integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
        {!! $menuBuilderView->scripts() !!}
    @endpush
</x-admin-layout>
