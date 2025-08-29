<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Hash;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $modelLabel = 'Tài khoản';
    protected static ?string $modelPLuralLabel = 'Tài khoản';

    protected static ?string $navigationGroup = 'Quản trị';
    protected static ?string $navigationIcon = 'heroicon-o-user-circle';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')->label('Tên')->inlineLabel()->required(),
                TextInput::make('email')
                    ->label('E-mail')->inlineLabel()
                    ->required()->autocomplete(false)
                    ->unique(ignoreRecord: true),
                TextInput::make('password')->autocomplete(false)
                    ->label('Mật khẩu')
                    ->required()
                    ->password()
                    ->visibleOn('create')
                    ->dehydrateStateUsing(fn(string $state): string => Hash::make($state))
                    ->dehydrated(fn(?string $state): bool => filled($state))
                    ->required(fn(string $operation): bool => $operation === 'create')->inlineLabel()->confirmed(),
                TextInput::make('password_confirmation')->required()
                    ->label('Xác nhận mật khẩu')->autocomplete(false)->visibleOn('create')
                    ->inlineLabel(),

                    Select::make('teacher_id')
                    ->label('Giáo viên')
                    ->relationship('teacher', 'name')  // Giả sử bạn có định nghĩa quan hệ `teacher` trong model User
                    ->searchable(),

                Select::make('role_id')->relationship('role', 'name')
                    ->label('Vai trò')
                    // ->disableOptionWhen(fn($value) => $value == 1)
                    // ->disabled(fn($record) => $record?->role_id == 1)
                    ->required()
                    ->default(null),
            ])->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Tên'),
                TextColumn::make('email')->label('Email'),
                TextColumn::make('role.name')->label('Vai trò'),
            ])
            ->filters([
                //
            ])
            ->actions([
                ActionGroup::make([
                    Tables\Actions\EditAction::make()->modalWidth('lg')->color('primary'),
                    Tables\Actions\EditAction::make('change-password')->form([
                        TextInput::make('password')->autocomplete(false)
                            ->label('Mật khẩu')
                            ->required()
                            ->password()->inlineLabel()
                            ->dehydrateStateUsing(fn(string $state): string => Hash::make($state))
                            ->dehydrated(fn(?string $state): bool => filled($state))->confirmed()->required(),
                        TextInput::make('password_confirmation')
                            ->label('Xác nhận mật khẩu')
                            ->required()
                            ->inlineLabel(),
                    ])->modalWidth('lg')->label('Đổi mật khẩu')->color('secondary')->icon('heroicon-o-lock-closed'),
                    DeleteAction::make()
                ]),
                
            ])->modifyQueryUsing(fn(Builder $query) => $query->latest())
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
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
            'index' => Pages\ListUsers::route('/'),
            // 'create' => Pages\CreateUser::route('/create'),
            // 'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
