<x-filament::page>
    <form wire:submit.prevent="save" class="space-y-6">
        @foreach ($data as $key => $value)
            <div>
                <x-filament::input.wrapper>
                    <x-filament::input.label for="{{ $key }}" :value="ucfirst($key)" />
                    <x-filament::input.text wire:model.defer="data.{{ $key }}" id="{{ $key }}" />
                </x-filament::input.wrapper>
            </div>
        @endforeach
        <div>
            <x-filament::button type="submit" color="primary">Lưu</x-filament::button>
        </div>
    </form>
</x-filament::page>
