@inject('Position', 'App\Models\Position')
@php
    use Carbon\Carbon;
@endphp

@extends('layouts.app')

@section('content')
    <div class="container-fluid page-header w-100" style="margin-bottom: 20px; padding: 0;">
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
    <div class="container mx-auto px-4 py-8">
        <div class="flex flex-col md:flex-row -mx-4">
            <!-- Profile Image Section -->
            <div class="w-full md:w-1/3 px-4 mb-8 md:mb-0 flex items-center justify-center">
                <div class="bg-white p-6 rounded-lg shadow-md text-center">
                    @if ($Teacher->cover)
                        <img class="w-48 h-48 rounded-full mx-auto object-cover"
                            src="{{ $Teacher->cover->getSignedUrl() ?? asset('resources/media/default_image.jpg') }}"
                            alt="{{ $Teacher->name }}">
                    @else
                        <img class="w-48 h-48 rounded-full mx-auto object-cover"
                            src="{{ asset('resources/media/default_image.jpg') }}" alt="{{ $Teacher->name }}">
                    @endif
                    <h1 class="text-2xl font-bold text-[#00afda] mt-4">{{ $Teacher->name }}</h1>
                    @php
                        $position = $Position
                            ::query()
                            ->where('id', '=', $Teacher->position_id)
                            ->select('name')
                            ->first();          
                    @endphp
                    <p class="text-[#00afda]">{{ $position->name }}</p>
                </div>
            </div>

            <!-- Content Section -->
            <div class="w-full md:w-2/3 px-4">
                <div class="bg-gray-100 p-6 rounded-lg shadow-md mb-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">Thông Tin</h2>
                    <p class="text-gray-800"><strong>Địa chỉ:</strong> {{ $Teacher->address }}</p>
                </div>

                <!-- Progress Teach Section -->
                <div class="bg-white p-6 rounded-lg shadow-md mb-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">Tiến Trình Giảng Dạy</h2>
                    <p class="text-gray-800 text-lg leading-relaxed">
                        {!! $Teacher->progress_teach !!}
                    </p>
                </div>
            </div>
        </div>

        <!-- Research Area Section -->
        <div class="w-full px-4 mt-8">
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h2 class="text-2xl font-bold text-gray-800 mb-4">Lĩnh Vực Nghiên Cứu</h2>
                <p class="text-gray-800 text-lg leading-relaxed">
                    {!! $Teacher->reseach_area !!}
                </p>
            </div>
        </div>
    </div>
@endsection
