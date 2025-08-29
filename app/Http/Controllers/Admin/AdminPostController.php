<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Infomation;
use App\Http\Requests\PostStoreRequest;
use App\Http\Requests\PostUpdateRequest;

class AdminPostController extends Controller
{
    public function index() {

        $posts = Infomation::query()->where('type','Tin tức');

        return view('admin.post.index', ['posts' => $posts->latest()->paginate(15)]);
    }

    public function store(PostStoreRequest $request) {
        $attributes = $request->validated();
        $attributes['author_id'] = $request->user()->id;

        if($request->hasFile('cover')) {
            $cover = request()->file('cover');
            $originName = $cover->getClientOriginalName();
            $extension = $cover->getClientOriginalExtension();
            $fileName = pathinfo($originName, PATHINFO_FILENAME);
            $fileName = $fileName . '_' . time() . '.' . $extension;

            $attributes['cover_path'] = '/storage/' . $cover
                ->storeAs('media', $fileName, 'public');
        }

        $post = Infomation::create($attributes);

        return redirect(route('admin.post.index'))->with('success', 'Thêm thành công');
    }

    public function create() {
        
    }

    public function show() {
        
    }

    public function edit(Infomation $post) {
    }

    public function update(PostUpdateRequest $request, Infomation $post) {
        $attributes = $request->validated();
        $attributes['author_id'] = $request->user()->id;

        if($request->hasFile('cover')) {
            $cover = request()->file('cover');
            $originName = $cover->getClientOriginalName();
            $extension = $cover->getClientOriginalExtension();
            $fileName = pathinfo($originName, PATHINFO_FILENAME);
            $fileName = $fileName . '_' . time() . '.' . $extension;

            $attributes['cover_path'] = '/storage/' . $cover
                ->storeAs('media', $fileName, 'public');
        }

        $post->fill($attributes)->save();
        return back()->with('success', 'Updated');
    }

    public function destroy(Infomation $post) {
        $post->delete();
        return back()->with('success', 'Xóa thành công');
    }

    // /**
    //  * @param String $content - Include HTML code
    //  * @return String post description
    //  */
    // protected function getDescriptionFromContent($content) {
    //     $textContent = strip_tags($content);
    //     $textContent = html_entity_decode($textContent, ENT_QUOTES, 'UTF-8');
    //     $textContent = preg_replace('/\p{Zs}/u', ' ', $textContent);
    //     $description = mb_substr($textContent, 0, 255);

    //     return $description;
    // }

}
