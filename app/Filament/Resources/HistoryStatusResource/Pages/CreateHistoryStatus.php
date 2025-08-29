<?php

namespace App\Filament\Resources\HistoryStatusResource\Pages;

use App\Filament\Resources\HistoryStatusResource;
use Filament\Resources\Pages\CreateRecord;

class CreateHistoryStatus extends CreateRecord
{
    protected static string $resource = HistoryStatusResource::class;

    // Chạy trước khi tạo bản ghi
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Lưu vào bảng status_computer (Không cần lưu lại vào bảng history_status ở đây)
        \App\Models\StatusComputer::create([
            'computer_id' => $data['computer_id'], // Lưu computer_id
            'status' => $data['status'], // Lưu status mới
        ]);
    
        return $data; // Trả về dữ liệu đã xử lý
    }
    
    // Chạy sau khi tạo bản ghi
    protected function afterCreate(): void {}
}
