<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ComputerResource\Pages;
use App\Filament\Resources\ComputerResource\RelationManagers;
use App\Models\Computer;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Illuminate\Support\Facades\Auth;
use Filament\Tables\Layouts\Grid;
use App\Models\RolesPermission;
class ComputerResource extends Resource
{
    protected static ?string $model = Computer::class;
    protected static ?string $modelLabel = 'Máy tính';
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    public static function shouldRegisterNavigation(): bool
    {
        return false; // Trả về false để ẩn nút này
    }
    public static function canCreate(): bool
    {
        $userRoleId = Auth::user()->role_id;

        // Kiểm tra nếu có permission với permission_id = 0 cho role_id này
        $hasPermission = RolesPermission::where('role_id', $userRoleId)
            ->where('permission_id', 4)
            ->exists();

        // Chỉ cho phép tạo mới nếu người dùng có permission_id = 0
        return $hasPermission;
    }
    public static function canViewTable(): bool
    {
        // Chỉ cho phép truy cập khi có `room_id`
        return request()->has('room_id');
    }
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('author_id')
                    ->disabled()
                    ->relationship(name: 'author', titleAttribute: 'name')
                    ->default(fn() => auth()->id())
                    ->label('Người viết'),
                TextInput::make('name')
                    ->label('Tên máy tính')
                    ->required(),
                TextInput::make('slug')
                    ->label('Slug')
                    ->required(),
                TextInput::make('cpu')
                    ->label('CPU')
                    ->required(),
                TextInput::make('main')
                    ->label('Mainboard')
                    ->required(),
                TextInput::make('ram')
                    ->label('RAM')
                    ->required(),
                TextInput::make('ssd')
                    ->label('SSD')
                    ->required(),
                TextInput::make('vga')
                    ->label('VGA')
                    ->required(),
                Select::make('room_id')
                    ->label('Phòng máy')
                    ->relationship('room', 'name')
                    ->required(),
            ]);
    }
    protected static function getFilteredComputers()
    {
        // Lấy bộ lọc đã được áp dụng từ request
        $room_id = request()->query('tableFilters')['room_id'] ?? null;

        // Tạo query cơ bản
        $query = Computer::query();

        // Áp dụng bộ lọc room_id nếu có
        if ($room_id) {
            $query->where('room_id', $room_id);
        }

        return $query->get();
    }

    public static function table(Table $table): Table
    {
        return $table
        ->columns([
            Tables\Columns\TextColumn::make('name')
                ->label('Tên máy'),
            Tables\Columns\TextColumn::make('room.name')
                ->label('Phòng máy'),
        ])
        ->filters([
            Tables\Filters\SelectFilter::make('room_id')
                ->label('Phòng máy')
                ->options(
                    \App\Models\ComputerRoom::all()->pluck('name', 'id')->toArray()
                ),
        ])
        // ->actions([
        //     Tables\Actions\EditAction::make()
        //         ->label('Chỉnh sửa')
        //         ->url(fn($record) => route('computers.edit', $record->id))
        //         ->visible(fn() => Auth::user()->role_id === 1),  // Liên kết tới trang chỉnh sửa
        //     Tables\Actions\DeleteAction::make()
        //         ->label('Xóa')
        //         ->icon('heroicon-o-trash')  // Icon của hành động xóa
        // ])
        ->bulkActions([
            Tables\Actions\DeleteBulkAction::make()
                ->label('Xóa hàng loạt')
                ->visible(fn() => Auth::user()->role_id === 1),
        ])
        ->view('filament.pages.custom-grid');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListComputers::route('/'),
            'create' => Pages\CreateComputer::route('/create'),
            'edit' => Pages\EditComputer::route('/{record}/edit'),
        ];
    }

}
