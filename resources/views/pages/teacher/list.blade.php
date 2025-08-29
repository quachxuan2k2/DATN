@inject('Teacher', 'App\Models\Teacher')
@php
    $teachers = $Teacher
        ::query()
        ->where('is_pinned', '=', 0)
        ->take(6)
        ->select('name', 'slug','link_facebook','link_insta', 'cover_path')
        ->get();
@endphp


@extends('layouts.app')
<style>
    .team-img {
        width: 100%;
        height: 250px;
        position: relative;
    }

    .team-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
</style>
@section('content')
    <div class="container-fluid page-header w-100" style="margin-bottom: 90px; padding: 0;">
        <div class="container">
            <div class="d-flex flex-column justify-content-center" style="min-height: 300px;">
                <h3 class="display-4 text-white text-uppercase">Giảng viên</h3>
                <div class="d-inline-flex text-white">
                    <p class="m-0 text-uppercase"><a class="text-white" href="">Trang chủ</a></p>
                    <i class="fa fa-angle-double-right pt-1 px-3"></i>
                    <p class="m-0 text-uppercase">Giảng viên</p>    
                </div>
            </div>
        </div>
    </div>
    <div class="section">


        <div class="row">
            @foreach ($teachers as $teacher)
                <div class="col-md-6 col-lg-3 text-center team mb-4">
                    <div class="team-item rounded overflow-hidden mb-2">
                        <div class="team-img">
                            @if ($teacher->cover)
                                <img class="img-fluid"
                                    src="{{ $teacher->cover->getSignedUrl() ?? Vite::asset('resources/media/default_image.jpg') }}"
                                    alt="{{ $teacher->name }}">
                            @else
                                <img class="img-fluid" src="{{ Vite::asset('resources/media/default_image.jpg') }}"
                                    alt="Default Image">
                            @endif
                            <div
                                class="team-social position-absolute w-100 h-100 d-flex justify-content-center align-items-center">
                                <a class="btn btn-outline-light btn-square mx-1"
                                    href="{{ route('giang-vien', ['slug' => $teacher->slug]) }}"><i
                                        class="fas fa-search"></i></a>
                                <a class="btn btn-outline-light btn-square mx-1" href="{{ $teacher['link_facebook'] }}"><i
                                        class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-outline-light btn-square mx-1" href="{{ $teacher['link_insta'] }}"><i
                                        class="fab fa-linkedin-in"></i></a>
                            </div>
                        </div>
                        <div class="bg-secondary p-4">
                            <h5>{{ $teacher->name }}</h5>
                            <p class="m-0">{{ $teacher->position }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
@endsection
