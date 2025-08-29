<?php

namespace App\Filament\Resources\PoisitionResource\Pages;

use App\Filament\Resources\PoisitionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPoisition extends EditRecord
{
    protected static string $resource = PoisitionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
