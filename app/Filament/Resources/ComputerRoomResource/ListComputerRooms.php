<?php

namespace App\Filament\Resources\ComputerRoomResource\Pages;

use App\Filament\Resources\ComputerRoomResource;
use \App\Filament\Widgets\ComputerRoomChart;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListComputerRooms extends ListRecords
{
    protected static string $resource = ComputerRoomResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

}
