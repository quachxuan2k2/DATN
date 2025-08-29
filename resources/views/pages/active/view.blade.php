@php
    use Carbon\Carbon;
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
<div class="container mx-auto px-4 py-8">
    <div class="flex flex-wrap -mx-4">
        <!-- Image Section -->
        {{-- <div class="w-full mb-8 rounded-full">
            @if ($Active->cover)
                <img class=" h-auto object-cover rounded-full  shadow-md" src="{{ $Active->cover->getSignedUrl() }}" alt="{{ $Active->title }}">
            @endif
        </div> --}}
        <!-- Content Section -->
        <div class="w-full px-4 mb-8">
            <div class="bg-gray-100 p-6 rounded-lg shadow-md">
                <h1 class="text-4xl font-bold text-[#00afda] mb-2">{{ $Active->title }}</h1>
            </div>

            <div class="bg-[#d6f1f8] p-6 rounded-lg shadow-md mt-4">
                <div class="text-gray-800 text-lg leading-relaxed">
                    {{ $Active->description }}
                </div>
            </div>
            <div class="bg-[#cdf0f9] p-6 rounded-lg shadow-md mt-4">
                <div class="text-gray-800 text-lg leading-relaxed">
                    {!! $Active->content !!}  
                </div>
            </div>
        </div>
    </div>

    <!-- Optional: Additional Information or Related Content -->
    <div class="mt-8">
        <!-- Additional sections can go here -->
    </div>
</div>
@endsection
