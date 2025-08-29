<?php

namespace App\Filament\Resources\InfomationResource\Pages;

use App\Filament\Resources\InfomationResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInfomations extends ListRecords
{
    protected static string $resource = InfomationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
