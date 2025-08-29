<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class JsonEditor extends Page
{
    protected static string $view = 'filament.pages.json-editor'; // Tạo file Blade tương ứng

    public $positions = [];

    public function mount()
    {
        // Đọc file JSON và gán vào thuộc tính
        $json = Storage::get('public/positions.json');
        $data = json_decode($json, true);
        $this->positions = $data['options'];
    }

    public function save()
    {
        // Xác thực dữ liệu
        Validator::make(['positions' => $this->positions], [
            'positions.*' => 'string|max:255',
        ])->validate();

        // Ghi lại vào file JSON
        $data = ['options' => $this->positions];
        Storage::put('public/positions.json', json_encode($data, JSON_PRETTY_PRINT));
        $this->notify('success', 'Đã lưu thành công!');
    }
}

