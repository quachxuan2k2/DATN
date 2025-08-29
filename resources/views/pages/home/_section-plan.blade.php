@inject('Plan', 'App\Models\Plan')
@php
    $plans = $Plan
        ::query()
        ->where('is_pinned', '=', 1)
        ->take(6)
        ->select('title', 'slug','description','from_date', 'to_date', 'cover_path')
        ->get();
@endphp

<div class="container-fluid py-5">
    <div class="container pt-5 pb-3">
        <div class="text-center mb-5">
            {{-- <h5 class="text-primary text-uppercase mb-3" style="letter-spacing: 5px;">Kế hoạch</h5> --}}
            <h1>Kế hoạch của khoa</h1>
        </div>
        <div class="flex flex-wrap -mx-4">
            @foreach ($plans as $plan)
                <div class="w-full sm:w-1/2 lg:w-1/3 px-4 mb-8">
                    <div class="bg-white rounded-lg overflow-hidden shadow-md border border-transparent transition duration-300 hover:shadow-lg hover:bg-orange-100 hover:border-orange-500">
                        @if ($plan->cover)
                            <a href="{{ $plan['slug'] }}">
                                <img class="w-full h-48 object-cover transition duration-300"
                                    src="{{ $plan->cover->getSignedUrl() ?? asset('resources/media/default_image.jpg') }}"
                                    alt="{{ $plan->title }}">
                            </a>
                        @endif
                        <div class="p-4 bg-opacity-60 text-black transition duration-300 hover:bg-[#00afda]">
                            <h4 class="text-lg font-semibold transition duration-300 hover:text-white max-h-[50px] overflow-hidden">{{ $plan->title }}</h4>
                            <p class="text-md  max-h-[70px] overflow-hidden">
                                {{ $plan->description }}
                            </p>
                            {{-- <div>Từ ngày: {{ $plan->from_date }}</div>
                            <div>Đến ngày:{{ $plan->to_date }}</div> --}}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
