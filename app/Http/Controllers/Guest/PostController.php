<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Menu\MenuItem;
use App\Models\Infomation;
use App\Services\BreadcrumbService;
use App\Services\PaginationService;
use App\Services\PostTypeService;
use Illuminate\Pagination\Paginator;


class PostController extends Controller
{
    public function index()
    {
        return view('pages.post.list', []);
    }
    public function showview(string $slug)
    {
        $infomation = Infomation::query()
            ->where('slug', $slug)
            ->where('type', 'Tin tức')
            ->first();
        return view('pages.post.index', [
            'infomation' => $infomation

        ]);
    }
}
