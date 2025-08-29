@props([
    'url' => '#',
    'title' => '',
    'tag' => '',
    'video' => '',
    'cover' => '',
])


<div class="h-100 shadow-xs relative flex max-h-full flex-col justify-between rounded-sm border-[1px] bg-white h-full">
    <a href="{{ $url }}" class="relative flex-1">
        <div class="list-documentary__article">
            {!! $cover !!}
        </div>
        <button
            class="absolute h-full w-full left-1/2 top-1/2 z-10 translate-x-[-50%] translate-y-[-50%] rounded-md px-4 py-2">
            <i class="fa-solid fa-play" style="color: rgba(255,255,255, 0.7);"></i>
        </button>
    </a>
    {{-- <div class="p-4 grow">
        <a href="{{ $url }}" class="block text-base font-medium">
            <p>{!! $title !!}</p>
        </a>
    </div> --}}


    @if ($tag != '')
        <span class="max-w-30 absolute z-10 top-4 bg-yellow-300 px-2 py-1">{{ $tag }}</span>
    @endif
</div>
