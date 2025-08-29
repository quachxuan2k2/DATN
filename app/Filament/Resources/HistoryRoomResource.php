<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HistoryRoomResource\Pages;
use App\Filament\Resources\HistoryRoomResource\RelationManagers;
use App\Models\HistoryRoom;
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
use Filament\Forms\Components\DatetimePicker;
use Illuminate\Support\Facades\Auth;
use App\Models\RolesPermission;
class HistoryRoomResource extends Resource
{
    protected static ?string $model = HistoryRoom::class;

    protected static ?string $navigationGroup = 'Phòng máy';    protected static ?string $navigationIcon = 'heroicon-o-computer-desktop';
    protected static ?string $navigationLabel = 'Lịch sử phòng máy';
    protected static ?string $modelPLuralLabel = 'Lịch sử phòng máy';
    protected static ?string $modelLabel = 'lịch sử phòng máy';

    public static function canCreate(): bool
    {
        $userRoleId = Auth::user()->role_id;

        // Kiểm tra nếu có permission với permission_id = 0 cho role_id nà
        $hasPermission = RolesPermission::where('role_id', $userRoleId)
            ->where('permission_id', 8)
            ->exists();

        // Chỉ cho phép tạo mới nếu người dùng có permission_id = 1
        return $hasPermission;
    }
    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                // Trường Biến Động
                TextInput::make('change')
                    ->label('Biến Động')
                    ->required(),

                    Select::make('status_id')
                    ->label('Trạng thái')
                    ->options(
                        \App\Models\StatusRooms::all()->pluck('status', 'id') // Lấy tên và id từ bảng computer_rooms
                    )
                    ->required(),

                // Trường Username
                TextInput::make('username')
                ->default(Auth::user()->name) // Gán tên người dùng hiện tại
                ->label('Người viết')
                ->readonly(),// Không cho phép người dùng chỉnh sửa
            
                // Trường Buổi
                Select::make('timeat')
                    ->label('Buổi')
                    ->options([
                        'Sáng' => 'Sáng',
                        'Chiều' => 'Chiều',
                        'Tối' => 'Tối',
                    ])
                    ->required(),

                // Trường Giờ Bắt Đầu
                DateTimePicker::make('startat')
                    ->label('Giờ Bắt Đầu')
                    ->required(),

                // Trường Giờ Kết Thúc
                DateTimePicker::make('endsat')
                    ->label('Giờ Kết Thúc')
                    ->required(),

                // Trường Mô Tả
                Textarea::make('description')
                    ->label('Mô Tả')
                    ->nullable(),

                // Trường Phòng Học (room_id)
                Select::make('room_id')
                    ->label('Phòng Học')
                    ->options(
                        \App\Models\ComputerRoom::all()->pluck('name', 'id') // Lấy tên và id từ bảng computer_rooms
                    )
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->wrap()->label('STT'),
                TextColumn::make('computerRoom.name') // 'room' là tên mối quan hệ trong model
                    ->wrap()
                    ->label('Tên phòng'),
                TextColumn::make('change')->wrap()->label('Biến động'),
                TextColumn::make('statusRooms.status')->wrap()->label('Trạng thái'),
                TextColumn::make('username')->wrap()->label('Người cập nhật'),
                TextColumn::make('startat')->wrap()->label('Ngày bắt đầu'),
                TextColumn::make('endsat')->wrap()->label('Ngày kết thúc'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                // Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListHistoryRooms::route('/'),
            // 'create' => Pages\CreateHistoryRoom::route('/create'),
            // 'edit' => Pages\EditHistoryRoom::route('/{record}/edit'),
        ];
    }
}
