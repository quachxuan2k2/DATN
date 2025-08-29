<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Services\BreadcrumbService;
use App\Services\PaginationService;
use App\Services\PostTypeService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Active;
use App\Models\Plan;
use App\Models\Teacher;
use App\Models\Infomation;
class ImageController extends Controller
{
  public function index()
  {
      // Lấy tất cả ảnh từ các bảng
      $activeImages = Active::select('cover_path')->get();
      $planImages = Plan::select('cover_path')->get();
      $teacherImages = Teacher::select('cover_path')->get();
      $informationImages = Infomation::whereIn('type', ['Chuyên ngành', 'Tuyển sinh', 'Tin tức', 'Cựu sinh viên'])->select('cover_path', 'type')->get();

      // Trả về view và truyền dữ liệu
      return view('pages.Image.index', compact('activeImages', 'planImages', 'teacherImages', 'informationImages'));
  }
}
