<?php

namespace App\Filament\Resources\ComputerRoomResource\Pages;

use App\Filament\Resources\ComputerRoomResource;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\EditRecord;

class EditComputerRoom extends EditRecord
{
    protected static string $resource = ComputerRoomResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make('save-post')->action(function ($livewire) {
                $livewire->save();
            }),
            Action::make('preview-post')
                ->url(fn($record) => '/' . $record->slug)
                ->outlined()
                ->label('Xem sơ đồ')->openUrlInNewTab(),
        ];
    }
}
