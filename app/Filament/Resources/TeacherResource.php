<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TeacherResource\Pages;
use App\Forms\Components\CkEditor;
use App\Models\Teacher;
use App\Services\TeacherTypeService;
use Awcodes\Curator\Actions\MediaAction;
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
use Illuminate\Support\Facades\Auth;

class TeacherResource extends Resource
{
    protected static ?string $model = Teacher::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $modelLabel = 'Thông tin giảng viên';
    protected static ?string $modelPluralLabel = 'Thông tin giảng viên';
    protected static ?string $navigationGroup = 'Bài viết';

    public static function form(Form $form): Form
    {
        $record = request()->route('record'); // Ensure 'record' is the correct route parameter

        // If you are using a resource route, you may want to retrieve the model like this:
        $record = Teacher::find(request()->route('record')); // Replace YourModel with your actual model

        // Check access rights
        if (Auth::user()->role_id !== 1 && Auth::user()->teacher_id !== $record->id) {
            abort(403, 'Bạn không có quyền này!');
        }
        return $form
            ->schema([

                TextInput::make('name')
                    ->label('Họ và tên giảng viên')
                    ->live(onBlur: true)
                    ->maxLength(255)
                    ->afterStateUpdated(fn(string $operation, $state, Set $set) => $operation === 'create' ? $set('slug', Str::slug($state)) : null)
                    ->required(),
                TextInput::make('slug')
                    ->maxLength(255)
                    ->unique(ignoreRecord: true)
                    ->label('Đường dẫn')
                    ->required(),
                TextInput::make('email')
                    ->maxLength(255)
                    ->label('Email'),
                TextInput::make('degree')
                    ->maxLength(255)
                    ->label('Học vị'),
                TextInput::make('link_facebook')
                    ->maxLength(255)
                    ->label('Đường dẫn trang facebook'),
                TextInput::make('link_insta')
                    ->maxLength(255)
                    ->label('Đường dẫn trang instagram'),
                TextInput::make('phone')
                    ->maxLength(255)
                    ->label('Số điện thoại'),
                Toggle::make('is_pinned')
                    ->label('Ghim lên đầu'),
                Select::make('position_id')
                    ->label('Vị trí công tác')
                    ->relationship('position', 'name'),  // Giả sử bạn có định nghĩa quan hệ `teacher` trong model User

                Textarea::make('address')
                    ->rows(2)
                    ->columnSpanFull()
                    ->label('Địa chỉ')
                    ->maxLength(1000),

                CuratorPicker::make('cover_path')
                    ->orderColumn('created_at')
                    ->label('Ảnh đại diện')
                    ->columns(4),
                Textarea::make('reseach_area')
                    ->label('Lĩnh vực nghiên cứu')
                    ->columnSpanFull()
                    ->maxLength(1000),

                CkEditor::make('progress_teach')
                    ->label('Quá trình giảng dạy')
                    ->columnSpanFull()

            ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->wrap()
                    ->label('Họ tên giảng viên')
                    ->searchable(),
                TextColumn::make('slug')
                    ->label('Đường dẫn'),
                TextColumn::make('link_facabook')
                    ->label('Đường dẫn'),
                TextColumn::make('link_insta')
                    ->label('Đường dẫn'),
                TextColumn::make('position.name')
                    ->label('Chức vụ'),
                ToggleColumn::make('is_pinned')
                    ->label('Ghim lên đầu')
                    ->disabled(),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->visible(fn($record): bool => Auth::user()->role_id === 1 || $record->id === Auth::user()->teacher_id),

                Tables\Actions\DeleteAction::make()
                    ->visible(fn($record) => Auth::user()->role_id === 1),
            ])

            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->visible(fn() => Auth::user()->role_id === 1),
                ]),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->pinned()->latest();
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
            'index' => Pages\ListTeacher::route('/'),
            'create' => Pages\CreateTeacher::route('/create'),
            'edit' => Pages\EditTeacher::route('/{record}/edit'),
        ];
    }
}
