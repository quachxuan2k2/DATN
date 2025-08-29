<?php

namespace App\Filament\Resources\HistoryStatusResource\Pages;

use App\Filament\Resources\HistoryStatusResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListHistoryStatuses extends ListRecords
{
    protected static string $resource = HistoryStatusResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
