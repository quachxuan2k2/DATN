@inject('Infomation', 'App\Models\Infomation')
@php
    $infomations = $Infomation::query()->take(6)->select('title', 'slug', 'cover_path')
    ->where('type','Cựu sinh viên')
    ->get();
@endphp
@extends('layouts.app')
@section('content')
<div class="container-fluid page-header w-100" style="margin-bottom: 90px; padding: 0;">
    <div class="container">
        <div class="d-flex flex-column justify-content-center" style="min-height: 300px;">
            <h3 class="display-4 text-white text-uppercase">Cựu sinh viên</h3>
            <div class="d-inline-flex text-white">
                <p class="m-0 text-uppercase"><a class="text-white" href="">Trang chủ</a></p>
                <i class="fa fa-angle-double-right pt-1 px-3"></i>
                <p class="m-0 text-uppercase">Cựu sinh viên</p>    
            </div>
        </div>
    </div>
</div>
    <div class="section">
        <div class="container">
            <div class="row">              
                @foreach ($infomations as $infomation)
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            @if ($infomation->cover)
                            <a href="{{ route('cuu-sinh-vien', ['slug' => $infomation->slug]) }}">
                                <img class="card-img-top" src="{{ $infomation->cover->getSignedUrl() ?? Vite::asset('resources/media/default_image.jpg') }}" alt="{{ $infomation->name }}">
                            </a>
                           @else
                                <img class="card-img-top" src="{{ Vite::asset('resources/media/default_image.jpg') }}" alt="Default Image">
                            @endif
                            <div class="card-body">
                                <h5 class="card-title">
                                    <a href="{{ route('cuu-sinh-vien', ['slug' => $infomation->slug]) }}">
                                        {{ $infomation->title }}
                                    </a>
                                </h5>
                            </div>
                        </div>
                    </div>                               
                @endforeach
            </div>
        </div>
    </div>
@endsection

