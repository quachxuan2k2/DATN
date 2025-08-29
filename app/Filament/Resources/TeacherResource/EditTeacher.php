<?php

namespace App\Filament\Resources\TeacherResource\Pages;

use App\Filament\Resources\TeacherResource;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\EditRecord;

class EditTeacher extends EditRecord
{
    protected static string $resource = TeacherResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make('save-post')->action(function ($livewire) {
                $livewire->save();
            }),
            Action::make('preview-post')
                ->url(fn($record) => '/giang-vien/' . $record->slug)
                ->outlined()
                ->label('Xem thông tin giáo viên')->openUrlInNewTab(),
            Actions\DeleteAction::make(),
        ];
    }
}
