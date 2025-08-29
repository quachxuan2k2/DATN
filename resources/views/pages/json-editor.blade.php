<x-filament::page>
    <form wire:submit.prevent="save">
        <h1 class="text-2xl font-semibold mb-4">Chỉnh sửa Chức Vụ</h1>
        
        <div class="space-y-4">
            @foreach($positions as $key => $value)
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">{{ $key }}</label>
                    <input 
                        type="text" 
                        wire:model="positions.{{ $key }}" 
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" 
                        placeholder="Nhập {{ $key }}"
                    />
                </div>
            @endforeach
        </div>

        <button type="submit" class="mt-4 inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
            Lưu
        </button>
    </form>

    @if (session()->has('success'))
        <div class="mt-4 text-green-600">
            {{ session('success') }}
        </div>
    @endif
</x-filament::page>
