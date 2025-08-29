@php
@endphp

<section>
    <div class="container-fluid p-0 pb-2">
        <div id="header-carousel" class="carousel slide carousel-fade" data-ride="carousel" data-interval="2000">
            <ol class="carousel-indicators">
                @foreach ($heroBanners as $index => $banner)
                    <li data-target="#header-carousel" data-slide-to="{{ $index }}" class="{{ $index == 0 ? 'active' : '' }}"></li>
                @endforeach
            </ol>
            <div class="carousel-inner">
                @foreach ($heroBanners as $index => $banner)
                    <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                        <img class="w-full h-[250px] sm:h-auto" src="{{ $banner['cover']?->getSignedUrl() }}" style="object-fit: cover;">
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
