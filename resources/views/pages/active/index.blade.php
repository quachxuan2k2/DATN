@inject('Active', 'App\Models\Active')
@php
    use Carbon\Carbon;
    $actives = $Active::query()->select('title','description', 'slug', 'cover_path')->paginate(6);
@endphp


@extends('layouts.app')

@section('content')
    <div class="container-fluid page-header w-100" style="margin-bottom: 20px; padding: 0;">
        <div class="container">
            <div class="d-flex flex-column justify-content-center" style="min-height: 300px;">
                <h3 class="display-4 text-white text-uppercase">Hoạt động sinh viên</h3>
                <div class="d-inline-flex text-white">
                    <p class="m-0 text-uppercase"><a class="text-white" href="">Trang chủ</a></p>
                    <i class="fa fa-angle-double-right pt-1 px-3"></i>
                    <p class="m-0 text-uppercase">Hoạt động sinh viên</p>
                </div>
            </div>
        </div>
    </div>
    <div class="section">
        <div class="row">
            @foreach ($actives as $active)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="rounded overflow-hidden mb-2">
                        @if ($active->cover)
                            <a href="{{ route('sinh-vien', ['slug' => $active->slug]) }}">
                                <img class="img-fluid w-100" style="height: 200px; object-fit: cover;"
                                    src="{{ $active->cover->getSignedUrl() ?? asset('resources/media/default_image.jpg') }}"
                                    alt="{{ $active->title }}">

                            </a>
                        @else
                            <img class="img-fluid w-100" style="height: 200px; object-fit: cover;"
                                src="{{ Vite::asset('resources/media/default_image.jpg') }}" alt="Default Image">
                        @endif
                        <div class="bg-secondary p-4">
                            <div class="d-flex justify-content-between mb-3">
                                <small class="m-0"><i class="fa fa-users text-primary mr-2"></i>{{ $active->view }}
                                    view</small>
                            </div>
                            <a class="h5"
                                href="{{ route('sinh-vien', ['slug' => $active->slug]) }}">{{ $active->title }}</a>
                            <div class="h-[70px] overflow-hidden text-justify">{{ $active->description }} </div> 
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
            {{ $actives->links() }}
        </div>
    </div>
@endsection
