<?php
namespace App\Filament\Resources\ComputerResource\Pages;

use Filament\Pages\Page;
use App\Models\Computer;

class CustomGrid extends Page
{
    protected static string $view = 'livewire.computer-grid'; // Đường dẫn đến Blade view

    public $computers;

    public function mount()
    {
        $this->computers = Computer::all(); // Lấy dữ liệu máy tính
    }

    public static function route(): string
    {
        return '/custom-grid'; // Đường dẫn của trang
    }
}

