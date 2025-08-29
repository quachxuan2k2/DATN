<!-- resources/views/components/tables/actions/view-action.blade.php -->
<div>
    <x-filament::modal
        wire:model.defer="openModal"
        :heading="'Chi tiết phòng máy'"
        :size="'lg'"
    >
        <x-slot name="content">
            <!-- Form chi tiết ở đây -->
            <div>
                <p><strong>Tên:</strong> {{ $record->name }}</p>
                <p><strong>Số lượng:</strong> {{ $record->quantity }}</p>
                <p><strong>Good:</strong> {{ $record->good }}</p>
                <p><strong>Broken:</strong> {{ $record->broken }}</p>
                <p><strong>Trạng thái:</strong> {{ $record->status }}</p>
            </div>
        </x-slot>
    </x-filament::modal>
</div>
