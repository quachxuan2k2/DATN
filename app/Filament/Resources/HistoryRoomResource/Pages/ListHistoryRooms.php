<?php

namespace App\Filament\Resources\HistoryRoomResource\Pages;

use App\Filament\Resources\HistoryRoomResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListHistoryRooms extends ListRecords
{
    protected static string $resource = HistoryRoomResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
