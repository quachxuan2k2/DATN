<?php

namespace App\Http\Controllers;

use App\Models\Computer;
use Illuminate\Http\Request;

class ComputerActionController extends Controller
{

    // Phương thức destroy để xóa máy tính
    public function destroy(Computer $computer)
    {
        $computer->delete();

        return redirect()->back()->with('success', 'Máy tính đã được xóa thành công.');
    }
}
