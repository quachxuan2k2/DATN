@inject('Infomation', 'App\Models\Infomation')
@php
    use Carbon\Carbon;
    $Infomations = $Infomation::query()->select('title', 'content', 'slug','description', 'cover_path')
    ->where('type','Tuyển sinh')
    ->get();
@endphp
<div class="bg-slate-50">
    <div class="section">
        <div class="pb-12 pt-10">
            <div class=" gap-8 md:gap-16">
                <div class="text-center md:col-span-1 md:text-left ">
                        <h1 class="title-section font-semibold">Thông tin tuyển sinh</h1>
                        <p class="text-base font-medium">Chất lượng - kỷ cương - niềm tin</p>                                 
                </div>
                <div class="col-span-3 md:col-span-2">
                        <div id="plansContainer" class="flex flex-wrap -mx-4">
                            @foreach ($Infomations->take(3) as $Admission)
                                <div class="w-full sm:w-1/2 md:w-1/3 px-4 mb-4 plan-item" data-title="{{ $Admission['title'] }}"
                                    data-from-date="{{ $Admission['from_date'] }}" data-to-date="{{ $Admission['to_date'] }}">
                                    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                                        @if ($Admission->cover)
                                            <img src="{{ $Admission->cover->getSignedUrl() }}" class="w-full h-48 object-cover"
                                                alt="{{ $Admission['title'] }}">
                                        @endif
                                        <div class="p-4">
                                            <h5 class="text-lg font-semibold overflow-hidden w-full mb-3" style="height:50px;">
                                                {{ $Admission['title'] }}
                                            </h5>
                                            <p class="text-gray-600 text-sm mt-2 overflow-hidden"
                                                style="display: -webkit-box; -webkit-box-orient: vertical; -webkit-line-clamp: 4; max-height: 60px; text-overflow: ellipsis;">
                                                {!! $Admission['description'] !!}</p>
                                            <a href="{{ $Admission['slug'] }}"
                                                class="inline-block mt-2 px-4 py-2 bg-[#00afda] text-white font-semibold rounded hover:bg-orange-600">Đọc thêm</a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>  
                    
                </div>
            </div>

        </div>
    </div>
