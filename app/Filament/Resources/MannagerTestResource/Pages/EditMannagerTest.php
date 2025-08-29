<?php

namespace App\Filament\Resources\MannagerTestResource\Pages;

use App\Filament\Resources\MannagerTestResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMannagerTest extends EditRecord
{
    protected static string $resource = MannagerTestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
