<?php

namespace App\Filament\Resources\HistoryStatusResource\Pages;

use App\Filament\Resources\HistoryStatusResource;
use App\Models\HistoryStatus;
use Filament\Resources\Pages\EditRecord;

class EditHistoryStatus extends EditRecord
{
    protected static string $resource = HistoryStatusResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Lưu vào bảng status_computer
        \App\Models\StatusComputer::updateOrCreate(
            [
                'computer_id' => $data['computer_id'], // Điều kiện tìm máy tính
            ],
            [
                'status' => $data['status'], // Cập nhật status mới
            ]
        );

        return $data; // Trả về dữ liệu đã xử lý
    }

    protected function afterSave(): void
    {
        $record = $this->record;

        // Tạo bản ghi trong bảng history_status
        HistoryStatus::create([
            'description' => $record->description,
            'main_content' => $record->main_content,
            'username' => auth()->user()->name, // Lưu tên người dùng
            'computer_id' => $record->computer_id, // Lưu thông tin máy tính
        ]);
    }
    
}
