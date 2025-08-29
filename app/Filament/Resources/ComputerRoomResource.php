<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ComputerRoomResource\RelationManagers\ComputerRelationManager; // Import Relation Manager
use App\Filament\Resources\ComputerRoomResource\Pages;
use App\Filament\Widgets\ComputerRoomChart;
use App\Models\ComputerRoom;
use App\Forms\Components\CkEditor;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\ViewComputerAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;
use App\Models\RolesPermission;

class ComputerRoomResource extends Resource
{
    protected static ?string $model = ComputerRoom::class;
    protected static ?string $navigationIcon = 'heroicon-o-computer-desktop';
    protected static ?string $navigationLabel = 'Phòng máy';
    protected static ?string $modelPLuralLabel = 'Phòng máy';
    protected static ?string $navigationGroup = 'Phòng máy';
    protected static ?string $modelLabel = 'Phòng máy';
    public static function canCreate(): bool
    {
        $userRoleId = Auth::user()->role_id;

        // Kiểm tra nếu có permission với permission_id = 0 cho role_id này
        $hasPermission = RolesPermission::where('role_id', $userRoleId)
            ->where('permission_id', 1)
            ->exists();

        // Chỉ cho phép tạo mới nếu người dùng có permission_id = 1
        return $hasPermission;
    }
    public static function form(Form $form): Form
    {
        $userRoleId = Auth::user()->role_id;
        $hasPermission = RolesPermission::where('role_id', $userRoleId)
            ->where('permission_id', 3)
            ->exists();
        if (!$hasPermission) {
            abort(404, 'Bạn không có quyền hạn này.');
        }
        return $form
            ->schema([
                Select::make('author_id')
                    ->disabled()
                    ->relationship(name: 'author', titleAttribute: 'name')
                    ->default(fn() => auth()->id())
                    ->label('Người viết'),
                TextInput::make('name')
                    ->label('Tên phòng')
                    ->required(),
                TextInput::make('address')
                    ->label('Địa chỉ'),
                TextInput::make('quanlity')
                    ->label('Số lượng'),
                TextArea::make('description')
                    ->label('Mô tả'),
                // TextInput::make('status')
                //     ->label('Trạng thái')
                //     ->disabled(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Tên phòng')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('latestStatus.status_id')
                    ->label('Trạng thái')
                    ->formatStateUsing(function ($state) {
                        $status = \App\Models\StatusRooms::find($state);
                        return $status ? $status->status : 'Không có trạng thái';
                    }),
                TextColumn::make('quanlity')
                    ->label('Số lượng'),
                TextColumn::make('address')
                    ->label('Địa chỉ'),
            ])
            ->actions([
                Tables\Actions\Action::make('view_computers')
                    ->label('Xem sơ đồ')
                    ->url(fn(ComputerRoom $record) => route('filament.resources.computers.index', ['room_id' => $record->id])),


                Tables\Actions\EditAction::make()
                    ->label('Chỉnh sửa')
                    ->visible(function () {
                        // Lấy role_id của người dùng hiện tại
                        $userRoleId = Auth::user()->role_id;
                        // Kiểm tra xem role_id có permission_id = 3 hay không
                        $hasPermission = RolesPermission::where('role_id', $userRoleId)
                            ->where('permission_id', 3)
                            ->exists();
                        return $hasPermission;
                    }),
                Tables\Actions\DeleteAction::make()
                    ->label('Xóa')
                    ->icon('heroicon-o-trash')
                    ->visible(function () {
                        $userRoleId = Auth::user()->role_id;
                        $hasPermission = RolesPermission::where('role_id', $userRoleId)
                            ->where('permission_id', 2)
                            ->exists();
                        return $hasPermission;
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->label('Xóa hàng loạt')
                        ->visible(fn() => Auth::user()->role_id === 1),

                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListComputerRooms::route('/'),
            'create' => Pages\CreateComputerRoom::route('/create'),
            'edit' => Pages\EditComputerRoom::route('/{record}/edit'),
        ];
    }
}
