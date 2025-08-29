<x-filament-panels::page>
    @if (Auth::check() && Auth::user()->role_id === 1)
        <!-- Hiển thị form nếu người dùng có quyền -->
        <x-filament-panels::form wire:submit="save">
            {{ $this->form }}
            <x-filament-panels::form.actions :actions="$this->getCachedFormActions()" :full-width="$this->hasFullWidthFormActions()" />
        </x-filament-panels::form>
    @else
        <!-- Hiển thị thông báo nếu người dùng không có quyền -->
        <p class="text-red-500">Bạn không có quyền thực hiện hành động này.</p>
    @endif
</x-filament-panels::page>
