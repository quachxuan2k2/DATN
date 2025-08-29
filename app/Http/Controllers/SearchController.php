<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    //

    public function index(Request $request)
    {
        if (!$request->has('keyword')) {
            abort(404);
        }
        $keyword = $request->get('keyword');
        $results = Post::query()
            ->where('content', 'like', '%' . $keyword . '%')
            ->orWhere('title', 'like', '%' . $keyword . '%')
            ->paginate(10);

        return view("pages.search.index", [
            'keyword' => $keyword,
            'results' => $results,
        ]);
    }
}
