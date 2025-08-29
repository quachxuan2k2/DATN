<div class="grid grid-cols-4 gap-4">
    @foreach($computers as $computer)
        <div class="p-4 border rounded">
            <h3 class="text-lg font-semibold">{{ $computer->name }}</h3>
            <p class="text-gray-600">{{ $computer->status }}</p>
        </div>
    @endforeach
</div>
