<?php

namespace App\Filament\Resources\StatusRoomsResource\Pages;

use App\Filament\Resources\StatusRoomsResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditStatusRooms extends EditRecord
{
    protected static string $resource = StatusRoomsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
