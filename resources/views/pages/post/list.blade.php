@inject('Infomation', 'App\Models\Infomation')
@php
    use Carbon\Carbon;
    $infomations = $Infomation
        ::query()
        ->select('title', 'slug', 'view', 'cover_path', 'updated_at')
        ->where('type', 'Tin tức')
        ->paginate(6);
@endphp


@extends('layouts.app')

@section('content')
    <div class="container-fluid page-header w-100" style="margin-bottom: 20px; padding: 0;">
        <div class="container">
            <div class="d-flex flex-column justify-content-center" style="min-height: 300px;">
                <h3 class="display-4 text-white text-uppercase">Tin tức</h3>
                <div class="d-inline-flex text-white">
                    <p class="m-0 text-uppercase"><a class="text-white" href="">Trang chủ</a></p>
                    <i class="fa fa-angle-double-right pt-1 px-3"></i>
                    <p class="m-0 text-uppercase">Tin tức</p>
                </div>
            </div>
        </div>
    </div>
    <div class="section">
        <div>
            <h2 class="py-4">Tin tức</h2>
        </div>
        <div class="row">
            @foreach ($infomations as $infomation)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="rounded overflow-hidden mb-2">
                        @if ($infomation->cover)
                            <a href="{{ $infomation['slug'] }}">
                                <img class="img-fluid w-100" style="height: 200px; object-fit: cover;"
                                    src="{{ $infomation->cover->getSignedUrl() ?? asset('resources/media/default_image.jpg') }}"
                                    alt="{{ $infomation->title }}">

                            </a>
                        @else
                            <img class="img-fluid w-100" style="height: 200px; object-fit: cover;"
                                src="{{ Vite::asset('resources/media/default_image.jpg') }}" alt="Default Image">
                        @endif
                        <div class="bg-secondary p-4">
                            <div class="d-flex justify-content-between mb-3">
                                <small class="m-0"><i class="fa fa-users text-primary mr-2"></i>{{ $infomation->view }}
                                    view</small>
                            </div>
                            <a class="h5"
                                href="{{ route('tin-tuc', ['slug' => $infomation->slug]) }}">{{ $infomation->title }}</a>
                            <div class="border-top mt-4 pt-4">
                                <div class="d-flex justify-content-between">
                                    <h6 class="m-0"><i class="fa fa-star text-primary mr-2"></i>4.5
                                        <small>(250)</small>
                                    </h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="d-flex justify-content-center">
            {{-- {{ $posts>links() }} --}}
        </div>
    </div>
@endsection
