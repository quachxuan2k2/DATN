<?php

namespace App\Filament\Resources\MannagerTestResource\Pages;

use App\Filament\Resources\MannagerTestResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMannagerTests extends ListRecords
{
    protected static string $resource = MannagerTestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
