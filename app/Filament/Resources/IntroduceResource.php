<?php

namespace App\Filament\Resources;

use App\Filament\Resources\IntroduceResource\Pages;
use App\Filament\Resources\IntroduceResource\RelationManagers;
use App\Models\Introduce;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class IntroduceResource extends Resource
{
    protected static ?string $model = Introduce::class;
    protected static ?string $navigationGroup = 'Giới thiệu';
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Textarea::make('gioithieu')
                ->label('Giới thiệu')
                ->required(),
            Forms\Components\Textarea::make('quatrinhphattrien')
                ->label('Quá trình phát triển')
                ->required(),
            Forms\Components\Textarea::make('sumenh')
                ->label('Sứ mệnh')
                ->required(),
            Forms\Components\Textarea::make('tamnhin')
                ->label('Tầm nhìn')
                ->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('gioithieu')->label('Giới thiệu')->limit(50),
            Tables\Columns\TextColumn::make('quatrinhphattrien')->label('Quá trình phát triển')->limit(50),
            Tables\Columns\TextColumn::make('sumenh')->label('Sứ mệnh')->limit(50),
            Tables\Columns\TextColumn::make('tamnhin')->label('Tầm nhìn')->limit(50),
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
            'index' => Pages\ListIntroduces::route('/'),
            'create' => Pages\CreateIntroduce::route('/create'),
            'edit' => Pages\EditIntroduce::route('/{record}/edit'),
        ];
    }    
}
