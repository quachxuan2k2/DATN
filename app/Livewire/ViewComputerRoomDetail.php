<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\ComputerRoom;

class ViewComputerRoomDetail extends Component
{
    public $openModal = false;
    public $record;

    public function mount($recordId)
    {
        $this->record = ComputerRoom::find($recordId);
    }

    public function render()
    {
        return view('components.tables.actions.view-action');
    }
}