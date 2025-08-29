<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MannagerTestResource\Pages;
use App\Filament\Resources\MannagerTestResource\RelationManagers;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Actions\Action;
class MannagerTestResource extends Resource
{
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                //
            ])
            ->filters([
                //
            ])
            ->actions([
                Action::make('go_to_qldethi')
                    ->label('Quản lý đề thi')
                    ->url('http://itf.viu.edu.vn:880/qldethi')
                    ->openUrlInNewTab() // Mở trong tab mới (tuỳ chọn)
            ]);
    }
    
    public static function getRelations(): array
    {
        return [
            //
        ];
    }
    
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMannagerTests::route('/'),
            'create' => Pages\CreateMannagerTest::route('/create'),
            'edit' => Pages\EditMannagerTest::route('/{record}/edit'),
        ];
    }    
}
