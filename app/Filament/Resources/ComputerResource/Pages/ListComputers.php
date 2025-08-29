<?php
namespace App\Filament\Resources\ComputerResource\Pages;

use App\Filament\Resources\ComputerResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListComputers extends ListRecords
{
    protected static string $resource = ComputerResource::class;

    // Đảm bảo phương thức này trả về một Builder hoặc null
    protected function getTableQuery(): ?Builder
    {
        $query = parent::getTableQuery(); // Gọi phương thức từ class cha

        // Nếu có room_id trong request, áp dụng điều kiện lọc
        if ($roomId = request()->query('room_id')) {
            $query->where('room_id', $roomId);
        }

        return $query;
    }
   public function mount(): void
    {
        // Nếu không có `room_id`, trả về 404
        if (! request()->has('room_id')) {
            abort(404);
        }

        parent::mount();
    }
    protected function getActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}




