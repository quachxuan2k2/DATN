@props([
    'url' => '#',
    'title' => '',
    'description' => '',
    'cover',
    'isHorizontal' => false,
    'tag' => '',
    'time' => null,
])

<div class="shadow-xs {{ $isHorizontal ? 'flex' : '' }} relative h-full max-h-full rounded-sm border-[1px] bg-white">
    <a href="{{ $url }}">
        <img class="{{ $isHorizontal ? 'w-[200px] h-full' : 'w-full h-[200px]' }} max-h-[240px] cursor-pointer object-cover"
            src="{{ empty($cover) ? Vite::asset('resources/media/default_image.jpg') : $cover }}"
            alt="{{ $title }}" alt="expert-avatar">
    </a>
    <div class="{{ $isHorizontal ? 'flex-1 p-4 text-left max-h-full' : 'px-4 py-4' }}">
        <a href="{{ $url }}" class="{{ $isHorizontal ? 'pb-2' : 'pb-1' }} font-bold block text-base">
            <p>{!! $title !!}</p>
        </a>

        {{-- @isset($time)
            <p class="mb-1 flex items-center text-sm text-slate-700">
                <x-heroicon-o-clock class="mr-1 h-4 w-4" />
                <span>{{ $time }}</span>
            </p>
        @endisset --}}

        {{-- <p class="text-left">{{ Illuminate\Support\Str::words($description, 15) }}</p> --}}
    </div>

    @if ($tag != '')
        <span class="max-w-30 absolute top-4 bg-yellow-300 px-2 py-1">{{ $tag }}</span>
    @endif
</div>
