<?php

namespace App\Filament\Resources;

use Filament\Forms\Components\DatePicker;
use Carbon\Carbon;
use App\Filament\Resources\HistoryStatusResource\Pages;
use App\Models\HistoryStatus;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use App\Filament\Resources\CreateAction;
use App\Models\RolesPermission;
use App\Models\StatusRooms;
use Illuminate\Support\Facades\Auth;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Actions\Action; // Thêm dòng này
use Filament\Forms\Components\Button;

class HistoryStatusResource extends Resource
{
    protected static ?string $model = HistoryStatus::class;

    protected static ?string $navigationIcon = 'heroicon-o-computer-desktop';
    protected static ?string $modelLabel = 'Lịch sử trạng thái máy';
    protected static ?string $navigationLabel = 'Lịch sử trạng thái máy';
    protected static ?string $navigationGroup = 'Phòng máy';
    protected static ?string $modelPluralLabel = 'lịch sử trạng thái máy';
    public static function canCreate(): bool
    {
        $userRoleId = Auth::user()->role_id;
        // Kiểm tra nếu có permission với permission_id = 0 cho role_id này
        $hasPermission = RolesPermission::where('role_id', $userRoleId)
            ->where('permission_id', 7)
            ->exists();
        return $hasPermission;
    }
    // Cấu hình form
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('username')
                    ->default(fn() => auth()->user()->name)
                    ->disabled() // Làm mờ đi nhưng vẫn cho phép gửi dữ liệu
                    ->dehydrated(), // Đảm bảo rằng giá trị của trường sẽ được gửi khi form submit

                Select::make('room_id')
                    ->label('Phòng máy')
                    ->options(\App\Models\ComputerRoom::all()->pluck('name', 'id'))
                    ->reactive() // Lắng nghe thay đổi của phòng máy
                    ->afterStateUpdated(fn(callable $set) => $set('computer_id', null)) // Reset máy tính khi phòng máy thay đổi
                    ->required(),

                Select::make('computer_id')
                    ->label('Tên máy tính')
                    ->options(function ($get) {
                        // Kiểm tra nếu phòng máy đã được chọn
                        $computerroom_id = $get('room_id');
                        if ($computerroom_id) {
                            return \App\Models\Computer::where('room_id', $computerroom_id)->pluck('name', 'id');
                        }
                        return [];
                    })
                    ->required(),
                TextInput::make('change')
                    ->label('Biến động')
                    ->required(),
                Select::make('status')
                    ->label('Trạng thái')
                    ->options([
                        'Hoạt động' => 'Hoạt động',
                        'Không hoạt động' => 'Không hoạt động',
                        'Bảo trì' => 'Bảo trì',
                        'Ngừng hoạt động' => 'Ngừng hoạt động',
                    ])
                    ->required()
                    ->placeholder('Chọn trạng thái'),

                TextInput::make('description')
                    ->label('Mô tả')
                    ->required(),
            ]);
    }

    // Cấu hình bảng

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('computer.name')
                    ->label('Tên máy tính'),

                TextColumn::make('computer.room_id')
                    ->label('Tên phòng máy')
                    ->formatStateUsing(function ($state) {
                        // Lấy tên phòng máy từ bảng ComputerRoom dựa vào room_id
                        $room = \App\Models\ComputerRoom::find($state);
                        return $room ? $room->name : 'Không có tên phòng';
                    }),


                TextColumn::make('computer_id')
                    ->label('Trạng thái')
                    ->formatStateUsing(function ($state, $record) { // Get the entire record
                        // Compare the created_at in the current record with created_at in StatusComputer
                        $status = \App\Models\StatusComputer::where('computer_id', $state) // Assuming $state is the computer_id
                            ->where('created_at', $record->created_at) // Access created_at from the current record
                            ->first(); // Get the first matching record

                        return $status ? $status->status : 'Không có trạng thái';
                    }),
                TextColumn::make('change')->label('Biến động'),
                TextColumn::make('username')->label('Người cập nhật'),
                TextColumn::make('created_at')->label('Ngày cập nhật')->sortable(),
            ])
            ->actions([
                Action::make('Xem')
                    ->label('Xem')
                    ->icon('heroicon-o-eye')
                    ->modalHeading('Thông tin chi tiết')
                    ->modalActions([])
                    ->modalSubheading('Các thông tin liên quan đến máy tính')
                    ->form(function ($record) {
                        $status = \App\Models\StatusComputer::where('computer_id', $record->computer_id)
                            ->where('created_at', $record->created_at)
                            ->first();

                        // Nếu không có trạng thái, tạo một biến để lưu giá trị mặc định
                        $statusValue = $status ? $status->status : 'Không có trạng thái';
                        return [
                            TextInput::make('name')
                                ->label('Tên máy tính')
                                ->default($record->computer->name)
                                ->disabled(),

                            TextInput::make('room')
                                ->label('Phòng máy')
                                ->default($record->computer->room->name)
                                ->disabled(),

                            TextInput::make('status')
                                ->label('Trạng thái')
                                ->default($statusValue)
                                ->disabled(),

                            TextInput::make('change')
                                ->label('Biến động')
                                ->default($record->change)
                                ->disabled(),
                            TextInput::make('description')
                                ->label('Mô tả')
                                ->default($record->description)
                                ->disabled(),
                            TextInput::make('username')
                                ->label('Người cập nhật')
                                ->default($record->username)
                                ->disabled(),

                            TextInput::make('created_at')
                                ->label('Ngày cập nhật')
                                ->default($record->created_at->format('d-m-Y'))
                                ->disabled(),
                        ];
                        
                    }) ->modalActions([]), // Ensures no buttons are displayed
                    
            ])
            ->filters([
                // Lọc theo ngày
                Filter::make('created_at')
                    ->form([
                        DatePicker::make('from')->label('Từ ngày'),
                        DatePicker::make('to')->label('Đến ngày'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['from'], fn($q, $from) => $q->whereDate('created_at', '>=', $from))
                            ->when($data['to'], fn($q, $to) => $q->whereDate('created_at', '<=', $to));
                    }),

                SelectFilter::make('room_id')
                    ->label('Phòng máy')
                    ->relationship('computer.room', 'name')
                    ->multiple() // Nếu bạn muốn cho phép chọn nhiều phòng máy
                    ->placeholder('Chọn phòng máy') // Nơi hiển thị trước khi chọn
                    ->options(\App\Models\ComputerRoom::all()->pluck('name', 'id')->toArray()), // Lấy danh sách phòng máy

            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListHistoryStatuses::route('/'),
            'create' => Pages\CreateHistoryStatus::route('/create'),
            //'edit' => Pages\EditHistoryStatus::route('/{record}/edit'),
        ];
    }
}
