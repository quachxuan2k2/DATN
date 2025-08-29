<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InfomationResource\Pages;
use App\Filament\Resources\InfomationResource\RelationManagers;
use App\Models\Infomation;
use App\Services\PostTypeService;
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
use App\Forms\Components\CkEditor;
use Illuminate\Support\Facades\Auth;
class InfomationResource extends Resource 
{
    protected static ?string $model = Infomation::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Bài viết';
    protected static ?string $modelLabel = 'Bài viết';
    protected static ?string $modelPLuralLabel = 'Bài viết';
    public static function form(Form $form): Form
    {
        if (Auth::user()->role_id !== 1) {
            abort(403, 'Bạn không có quyền này !');
        }
        return $form
            ->schema(components: [
                Select::make('author_id')
                    ->disabled()
                    // ->required()
                    ->relationship(name: 'author', titleAttribute: 'name')
                    ->default(fn() => auth()->id())
                    ->label('Người viết'),
                TextInput::make('title')->label('Tiêu đề')
                    ->live(onBlur: true)
                    ->maxLength(255)
                    ->afterStateUpdated(fn(string $operation, $state, Set $set) => $operation === 'create' ? $set('slug', Str::slug($state)) : null)
                    ->required(),
                TextInput::make('slug')->maxLength(255)
                    ->unique(ignoreRecord: true)
                    ->label('Đường dẫn')
                    ->required(),
                Select::make('type')
                    ->label('Loại thông tin')
                    ->options([
                        'Tin tức' => 'Tin tức',
                        'Chuyên ngành' => 'Chuyên ngành',
                        'Tuyển sinh' => 'Tuyển sinh',
                        'Cựu sinh viên' => 'Cựu sinh viên',
                    ])
                    ->default('1')
                    ->required(),
                Toggle::make('is_pinned')->label('Ghim lên đầu'),
                Textarea::make('description')->rows(4)->columnSpanFull()->label('Mô tả')->maxLength(100000),
                CuratorPicker::make('cover_path')
                    ->orderColumn('created_at')
                    ->label('Ảnh bìa')
                    ->columns(4),
                CkEditor::make('content')
                    ->label('Nội dung')
                    ->columnSpanFull()
            ])->columns(2);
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
                Tables\Actions\EditAction::make()
                ->visible(fn() => Auth::user()->role_id === 1),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                    ->visible(fn() => Auth::user()->role_id === 1),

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
            'index' => Pages\ListInfomations::route('/'),
            'create' => Pages\CreateInfomation::route('/create'),
            'edit' => Pages\EditInfomation::route('/{record}/edit'),
        ];
    }
}
