<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PoisitionResource\Pages;
use App\Filament\Resources\PoisitionResource\RelationManagers;
use App\Models\Position;
use Awcodes\Curator\Components\Forms\CuratorPicker;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ViewField;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;
use Filament\Forms\Components\DatePicker;
use Illuminate\Support\Facades\Auth;

class PoisitionResource extends Resource
{
    protected static ?string $model = Position::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $modelLabel = 'Vị trí công tác';
    protected static ?string $modelPLuralLabel = 'Vị trí công tác';

    protected static ?string $navigationGroup = 'Cài đặt';
    public static function form(Form $form): Form
    {
        if (Auth::user()->role_id !== 1) {
            abort(403, 'Bạn không có quyền này !');
        }
        return $form
            ->schema([        
                TextInput::make('id')->maxLength(255)
                    ->label('ID')
                    ->disabled(),
                TextInput::make('name')->maxLength(255)
                    ->label('Tên vị trí công tác')
                    ->required(),
                
            ]);
    }



    public static function table(Table $table): Table
    {
        return $table

            ->columns([
                TextColumn::make('id')->wrap()->label('ID')->searchable(),
                TextColumn::make('name')->label('Tên vị trí công tác')->limit(20),            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->visible(fn() => Auth::user()->role_id === 1),

                // DeleteAction::make()
                //     ->visible(fn() => Auth::user()->role_id === 1),

            ]);
    }
  
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPoisitions::route('/'),
            'create' => Pages\CreatePoisition::route('/create'),
            // 'edit' => Pages\EditPoisition::route('/{record}/edit'),
        ];
    }
}
