<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Illuminate\Support\Facades\Config;

class Settings extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-cog';
    protected static ?string $navigationLabel = 'Cấu hình hệ thống';
    protected static ?string $title = 'Chỉnh sửa cấu hình';

    // Không sử dụng bảng
    protected static string $view = 'filament.pages.settings';

    public $data = [];

    public function mount(): void
    {
        // Lấy giá trị từ file config
        $this->data = Config::get('settings', []);
    }

    public function save(): void
    {
        $settingsPath = config_path('settings.php');

        // Cập nhật file config/settings.php
        $configContent = "<?php\n\nreturn " . var_export($this->data, true) . ";\n";
        file_put_contents($settingsPath, $configContent);

        $this->notify('success', 'Cấu hình đã được cập nhật!');
    }
}
