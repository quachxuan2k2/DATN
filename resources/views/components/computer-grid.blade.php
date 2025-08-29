<div class="grid grid-cols-4 gap-4 p-4">
    @foreach($computers as $computer)
        <div class="bg-white p-4 border rounded-lg shadow-md">
            <h2 class="text-lg font-semibold">{{ $computer->name }}</h2>
            <p class="text-sm text-gray-600">{{ $computer->status }}</p>
        </div>
    @endforeach
</div>
