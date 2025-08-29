<div class="flex flex-col relative h-full max-h-full inline-block rounded-md overflow-hidden">
    <div class="w-full relative">{{ $image }}</div>
    <div class="max-w-full grid items-start text-center pt-1 relative">

        <div class="w-full text-xl text-white bg-gradient-to-r from-sky-500 to-sky-700 rounded-lg p-3">{{ $degree }}{{ $name }}</div>
        <div>
            <div class="max-w-full pt-3">{{ $title }}</div>
            @if( isset($description))
                <div class="max-w-full pt-2">{{ $description }}</div>
            @endif
        </div>
    </div>

</div>
