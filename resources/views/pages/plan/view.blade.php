@php
    use Carbon\Carbon;
@endphp

@extends('layouts.app')

@section('content')
<div class="container-fluid page-header w-100" style="margin-bottom: 20px; padding: 0;">
    <div class="container">
        <div class="d-flex flex-column justify-content-center" style="min-height: 300px;">
            <h3 class="display-4 text-white text-uppercase">Kế hoạch</h3>
            <div class="d-inline-flex text-white">
                <p class="m-0 text-uppercase"><a class="text-white" href="">Trang chủ</a></p>
                <i class="fa fa-angle-double-right pt-1 px-3"></i>
                <p class="m-0 text-uppercase">Kế hoạch</p>
            </div>
        </div>
    </div>
</div>
<div class="container mx-auto px-4 py-8">
    <div class="flex flex-wrap -mx-4">
        <!-- Content Section -->
        <div class="w-full px-4 mb-8">
            <div class="bg-gray-100 p-6 rounded-lg shadow-md">
                <h1 class="text-4xl font-bold text-[#00afda] mb-2">{{ $Plan->title }}</h1>
                <p class="text-gray-700 text-lg mb-4">
                    Từ ngày: 
                    <span class="font-semibold text-[#00afda] relative inline-block">
                        {{ Carbon::parse($Plan->from_date)->format('d-m-Y') }}
                        <span class="absolute inset-0 bg-gradient-to-r from-orange-400 via-orange-500 to-orange-600 opacity-30 blur-sm"></span>
                    </span>
                    - 
                    Đến ngày: 
                    <span class="font-semibold text-[#00afda] relative inline-block">
                        {{ Carbon::parse($Plan->to_date)->format('d-m-Y') }}
                        <span class="absolute inset-0 bg-gradient-to-r from-orange-400 via-orange-500 to-orange-600 opacity-30 blur-sm"></span>
                    </span>
                </p>
            </div>
            <div class="bg-[#d6f1f8] p-6 rounded-lg shadow-md mt-4">
                <div class="text-gray-800 text-lg leading-relaxed">
                    {{ $Plan->description }}
                </div>
            </div>
            <div class="bg-[#cdf0f9] p-6 rounded-lg shadow-md mt-4">
                <div class="text-gray-800 text-lg leading-relaxed">
                    {!! $Plan->content !!}  
                </div>
            </div>
        </div>
    </div>
    
</div>
@endsection
