<?php

namespace App\Filament\Resources\PlanResource\Pages;

use App\Filament\Resources\PlanResource;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\EditRecord;

class EditPlan extends EditRecord
{
    protected static string $resource = PlanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make('save-post')->action(function ($livewire) {
                $livewire->save();
            }),
            Action::make('preview-post')
                ->url(fn($record) => '/' . $record->slug)
                ->outlined()
                ->label('Xem kế hoạch')->openUrlInNewTab(),
            Actions\DeleteAction::make(),
        ];
    }
}
