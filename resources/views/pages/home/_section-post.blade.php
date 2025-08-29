@inject('Infomation', 'App\Models\Infomation')
@php
    $Infomations = $Infomation
        ::query()
        ->where('is_pinned', '=', 1)
        ->take(6)
        ->select('title', 'slug', 'view','description', 'cover_path')
        ->where('type', 'Tin tức')
        ->get();
@endphp
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="text-center mb-5">
            <h5 class="text-primary text-uppercase mb-3" style="letter-spacing: 5px;">Tin Tức</h5>
            <h1>Tin tức nổi bật</h1>
        </div>
        <div class="row">
            @foreach ($Infomations as $post)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="rounded mb-2">
                        @if ($post->cover)
                            <a href="{{ $post['slug'] }}">
                                <img class="img-fluid w-100" style="height: 200px; object-fit: cover;"
                                    src="{{ $post->cover->getSignedUrl() ?? asset('resources/media/default_image.jpg') }}"
                                    alt="{{ $post->title }}">
                            </a>
                        @else
                            <img class="img-fluid w-100" style="height: 200px; object-fit: cover;"
                                src="{{ Vite::asset('resources/media/default_image.jpg') }}" alt="Default Image">
                        @endif
                        <div class="bg-secondary p-4">
                            <div class="d-flex justify-content-between mb-3">
                                <small class="m-0">
                                    <i class="fa fa-users text-primary mr-2"></i>{{ $post->view }} view
                                </small>
                            </div>

                            <a class="text-[black] block h-[80px] overflow-hidden text-ellipsis w-full text-lg font-semibold"
                                href="{{ $post['slug'] }}">
                                {{ $post->title }}
                            </a>
                            <p
                                class="text-[black] mt-3 block h-[100px] overflow-hidden text-ellipsis w-full text-md ">
                                {{ $post->description }}
                            </p>
                            <div class="border-top mt-4 pt-4">
                                <div class="d-flex justify-content-between">
                                    <h6 class="m-0">
                                        <i class="fa fa-star text-primary mr-2"></i>4.5
                                        <small>(250)</small>
                                    </h6>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
