@inject('Infomation', 'App\Models\Infomation')
@php
    use Carbon\Carbon;
    $infomations = $Infomation::query()
        ->select('title','description', 'content', 'slug', 'cover_path')
        ->where('type', 'Tuyển sinh')
        ->get();
@endphp

@extends('layouts.app')
<style>
    /* custom.css */
    .truncate-multiline {
        display: -webkit-box;
        -webkit-line-clamp: 4;
        /* Change this to the number of lines you want */
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
    }
</style>
@section('content')
<div class="container-fluid page-header w-100" style="margin-bottom: 20px; padding: 0;">
    <div class="container">
        <div class="d-flex flex-column justify-content-center" style="min-height: 300px;">
            <h3 class="display-4 text-white text-uppercase">Tuyển sinh</h3>
            <div class="d-inline-flex text-white">
                <p class="m-0 text-uppercase"><a class="text-white" href="">Trang chủ</a></p>
                <i class="fa fa-angle-double-right pt-1 px-3"></i>
                <p class="m-0 text-uppercase">Tuyển sinh</p>
            </div>
        </div>
    </div>
</div>
    <div class="container mx-auto px-4">
        <!-- Search Form -->
        <div id="plansContainer" class="flex flex-wrap -mx-4">
            @foreach ($infomations as $infomation)
                <div class="w-full sm:w-1/2 md:w-1/3 px-4 mb-4 plan-item" data-title="{{ $infomation['title'] }}"
                    data-from-date="{{ $Infomation['from_date'] }}" data-to-date="{{ $infomation['to_date'] }}">
                    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                        @if ($infomation->cover)
                            <img src="{{ $infomation->cover->getSignedUrl() }}" class="w-full h-48 object-cover"
                                alt="{{ $infomation['title'] }}">
                        @endif
                        <div class="p-4">
                            <h5 class="text-lg font-semibold">{{ $infomation['title'] }}</h5>
                            <div class="h-[70px] overflow-hidden text-justify">{{ $infomation['description'] }} </div>
                            <a href="{{ route('tuyen-sinh', ['slug' => $infomation->slug]) }}"
                                class="inline-block mt-4 px-4 py-2 bg-[#00afda] text-white font-semibold rounded hover:bg-orange-600">Xem thêm</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
