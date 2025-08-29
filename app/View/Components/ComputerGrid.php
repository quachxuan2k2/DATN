<?php

namespace App\View\Components;

use Illuminate\View\Component;
use App\Models\Computer;

class ComputerGrid extends Component
{
    public $computers;

    public function __construct($computers)
    {
        $this->computers = $computers;
    }

    public function render()
    {
        return view('components.computer-grid');
    }
}
