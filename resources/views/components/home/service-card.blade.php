<div class="flex flex-col h-full rounded-md overflow-hidden">
    <div class="w-full aspect-video">{{ $image }}</div>
    <div class="grow grid items-center bg-sky-50 text-center p-8 pt-12 relative">
        <div
            class="absolute top-0 border-4 border-white -translate-y-1/2 left-0 right-0 mx-auto h-16 w-16 rounded-full bg-sky-600 text-white">
            {{ $icon }}</div>
        <div class="text-xl font-bold">{{ $title }}</div>
        {{ $content }}
    </div>

</div>
