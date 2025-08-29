@inject('Plan', 'App\Models\Plan')
@php
    use Carbon\Carbon;
    $plans = $Plan::query()->take(6)->select('title','description', 'content', 'slug', 'from_date', 'to_date', 'cover_path')->get();
@endphp

@extends('layouts.app')

@section('content')
    <div class="container-fluid page-header w-100" style="margin-bottom: 20px; padding: 0;">
        <div class="container">
            <div class="d-flex flex-column justify-content-center" style="min-height: 300px;">
                <h3 class="display-4 text-white text-uppercase">Kế hoạch</h3>
                <div class="d-inline-flex text-white">
                    <p class="m-0 text-uppercase"><a class="text-white" href="">Trang chủ</a></p>
                    <i class="fa fa-angle-double-right pt-1 px-3"></i>
                    <p class="m-0 text-uppercase">Kế hoạch</p>
                </div>
            </div>
        </div>
    </div>
    <div class="container mx-auto px-4">
        <!-- Search Form -->
        <form id="searchForm"
            class="mb-4 flex flex-col sm:flex-row items-end sm:items-center sm:justify-end space-y-4 sm:space-y-0 sm:space-x-4">
            <div class="flex flex-col w-full sm:w-auto">
                <input type="text" id="searchText" placeholder="Tìm kiếm theo tiêu đề"
                    class="border border-gray-300 rounded px-4 py-2 w-full sm:w-64">
                <input type="date" id="searchDate" placeholder="Tìm kiếm theo ngày"
                    class="border border-gray-300 rounded px-4 py-2 w-full sm:w-64 mt-2 sm:mt-0">
            </div>
            <div class="flex flex-col w-full sm:w-auto space-y-2">
                <button type="submit"
                    class="bg-[#00afda] text-white px-4 py-2 rounded hover:bg-orange-600 w-full sm:w-auto">Tìm
                    kiếm</button>
                <button type="button" id="resetButton"
                    class="bg-[#00afda] text-white px-4 py-2 rounded hover:bg-gray-400 w-full sm:w-auto">Làm mới</button>
            </div>
        </form>

        <div id="plansContainer" class="flex flex-wrap -mx-4">
            @foreach ($plans as $plan)
                <div class="w-full sm:w-1/2 md:w-1/3 px-4 mb-4 plan-item" data-title="{{ $plan['title'] }}"
                    data-from-date="{{ $plan['from_date'] }}" data-to-date="{{ $plan['to_date'] }}">
                    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                        @if ($plan->cover)
                            <img src="{{ $plan->cover->getSignedUrl() }}" class="w-full h-48 object-cover"
                                alt="{{ $plan['title'] }}">
                        @endif
                        <div class="p-4">
                            <h5 class="text-lg font-semibold">{{ $plan['title'] }}</h5>
                            <div class="h-[70px] overflow-hidden text-justify">{{ $plan['description'] }} </div>
                            <p class="text-gray-600 text-sm mt-2">Từ ngày :
                                {{ Carbon::parse($plan['from_date'])->format('d-m-Y') }} <br>Đến ngày :
                                {{ Carbon::parse($plan['to_date'])->format('d-m-Y') }}</p>
                            <a href="{{ route('ke-hoach', ['slug' => $plan->slug]) }}"
                                class="inline-block px-4 py-2 bg-[#00afda] text-white font-semibold rounded hover:bg-orange-600">Xem thêm</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Include jQuery or use Vanilla JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        $('#searchForm').on('submit', function(e) {
            e.preventDefault();
            let searchText = $('#searchText').val().toLowerCase();
            let searchDate = $('#searchDate').val();

            $('.plan-item').each(function() {
                let title = $(this).data('title').toLowerCase();
                let fromDate = $(this).data('from-date');
                let toDate = $(this).data('to-date');

                let matchesText = !searchText || title.includes(searchText);
                let matchesDate = !searchDate || (searchDate >= fromDate && searchDate <= toDate);

                if (matchesText && matchesDate) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        });

        $('#resetButton').on('click', function() {
            $('#searchText').val('');
            $('#searchDate').val('');
            $('.plan-item').show();
        });
    </script>
@endsection
