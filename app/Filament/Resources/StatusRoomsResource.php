<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StatusRoomsResource\Pages;
use App\Filament\Resources\StatusRoomsResource\RelationManagers;
use App\Models\StatusRooms;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\Textarea;





class StatusRoomsResource extends Resource
{
    protected static ?string $model = StatusRooms::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $modelLabel = 'Thêm trạng thái';
    protected static ?string $navigationLabel = 'Thêm trạng thái';
    protected static ?string $modelPluralLabel = 'Thêm trạng thái';
    protected static ?string $navigationGroup = 'Phòng máy';
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('status')
                    ->label('Trạng thái')
                    ->required(),
                    TextArea::make('description')
                    ->label('Mô tả')
                ,
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('status')
                ->label('Trạng thái'),
                TextColumn::make('description')
                ->label('Mô tả'),
                //
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ;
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
            'index' => Pages\ListStatusRooms::route('/'),
            'create' => Pages\CreateStatusRooms::route('/create'),
            'edit' => Pages\EditStatusRooms::route('/{record}/edit'),
        ];
    }    
}
