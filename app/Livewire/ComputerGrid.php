<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Computer;

class ComputerGrid extends Component
{
    public $computers;

    public function mount()
    {
        $this->computers = Computer::all(); // Hoặc sử dụng query builder để lọc dữ liệu
    }

    public function render()
    {
        return view('livewire.computer-grid');
    }
}
