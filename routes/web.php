<?php

use App\Http\Controllers\Guest\HomeController as GuestHomeController;
use App\Http\Controllers\Guest\PostController;
use App\Http\Controllers\MajorController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\Computer1Controller;
use App\Http\Controllers\AlumniController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\ActiveController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\AdmissionController;
use App\Http\Controllers\Guest\MedicalController;
use App\Http\Controllers\SearchController;
use App\Models\Admission;
use App\Models\Alumni;
use Illuminate\Support\Facades\Route;
use App\Filament\Resources\ComputerResource\Pages\ListComputers;
use App\Filament\Resources\ComputerResource\Pages\CustomGrid;
use App\Http\Controllers\ComputerActionController;
use App\Models\Computer;
use App\Filament\Pages\JsonEditor;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::get('admin/computers/{computer}/edit', function (Computer $computer) {
    // Trả về view chỉnh sửa hoặc xử lý chỉnh sửa tại đây
    return view('admin.computers.edit', ['computer' => $computer]);
})->name('computers.edit');

Route::delete('/computers/{computer}', [ComputerActionController::class, 'destroy'])->name('computers.destroy');
Route::get('/custom-grid', CustomGrid::class);
Route::get('/computers', [ListComputers::class, '__invoke'])->name('filament.resources.computers.index');
Route::redirect('/login', '/')->name('login');

Route::get('/cuu-sinh-vien', [AlumniController::class, 'index']);
Route::get('/ke-hoach', [PlanController::class, 'index']);
Route::get('/tuyen-sinh', [AdmissionController::class, 'index']);
Route::get('/tin-tuc', [PostController::class, 'index']);
Route::get('/sinh-vien', [ActiveController::class, 'index']);
Route::get('/giang-vien', [TeacherController::class, 'index']);
Route::get('/thu-vien-anh', [ImageController::class, 'index']);
Route::get('/json-editor', JsonEditor::class);
// chi tiết
Route::get('/tin-tuc/{slug}', [PostController::class, 'showview'])->name('tin-tuc');
Route::get('/cuu-sinh-vien/{slug}', [AlumniController::class, 'showview'])->name('cuu-sinh-vien');
Route::get('/ke-hoach/{slug}', [PlanController::class, 'showview'])->name('ke-hoach');
Route::get('/tuyen-sinh/{slug}', [AdmissionController::class, 'view'])->name('tuyen-sinh');
Route::get('/sinh-vien/{slug}', [ActiveController::class, 'showview'])->name('sinh-vien');
Route::get('/giang-vien/{slug}', [TeacherController::class, 'showview'])->name('giang-vien');

Route::get('/chuyen-nganh/{slug}', [MajorController::class, 'show'])->name('chuyen-nganh');
Route::get('/gallery', [ImageController::class, 'index'])->name('gallery.index');

Route::get('/', [GuestHomeController::class, 'index'])->name('home');
Route::fallback(function () {
    abort(404); // Hoặc có thể trả về view tùy chỉnh cho 404
});
require __DIR__ . '/auth.php';
Route::fallback(function () {
    abort(404); // Hoặc trả về view 404 tùy chỉnh
});

// Auth::routes();

