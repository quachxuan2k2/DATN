@props([
    'breadcrumbs' => [],
])
<ul class="flex items-center">
    <li>
        <a href="/">Trang chủ</a>
    </li>
    @if ($breadcrumbs)
        @foreach ($breadcrumbs->reverse() as $breadcrumb)
            <li class="pl-1 last:text-primary-600">
                <x-heroicon-o-chevron-right class="relative top-[-1px] inline-block h-4 w-4 !text-gray-500" />
                <a href="{{ $breadcrumb->slug }}">{{ $breadcrumb->name }}</a>
            </li>
        @endforeach
    @endif
</ul>
