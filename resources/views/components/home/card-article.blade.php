@props([
    'url' => '#',
    'title' => '',
    'description' => '',
    'cover' => '',
    'tag' => '',
])

<div class="shadow-xs relative flex max-h-full h-full w-full rounded-sm bg-white">
    <a class="w-2/5" href="{{ $url }}">
        <img class="h-full max-h-[240px] w-full cursor-pointer object-cover"
            src="{{ empty($cover) ? Vite::asset('resources/media/default_image.jpg') : $cover }}"
            alt="{{ $title }}" alt="expert-avatar">
    </a>
    <div class="max-h-full w-3/5 flex-1 p-4 text-left">
        <a href="{{ $url }}" class="block pb-2 text-base font-semibold">
            <p>{{ $title }}</p>
        </a>
        {{-- <p class=" overflow-hidden text-gray-600">{{ $description }}</p> --}}
    </div>

    @if ($tag != '')
        <span class="max-w-30 absolute top-4 bg-yellow-300 px-2 py-1">{{ $tag }}</span>
    @endif
</div>
