<?php
namespace App\Services;

use App\Models\PostType;
use Exception;

class PostTypeService
{

    public function getAllPostTypes(PostType $ignoredRecord = null)
    {
        $postTypes = PostType::tree()
            ->depthFirst()
            ->get()->map(function ($postType) {
                $postType->name = str_repeat(PostType::$separator, $postType->depth) . ($postType->depth > 0 ? ' ' : '') . $postType->name;
                return $postType;
            });
        if ($ignoredRecord) {
            $postTypes = $postTypes->filter(fn($postType) => $postType->id != $ignoredRecord->id);
        }
        return $postTypes->pluck('name', 'id');
    }
    public function createPostType($post_type_id, $post_type)
    {

    }

    public function updatePostType($post_type_id, $post_type)
    {

    }

    public function getPostTypePath(PostType $postType)
    {
        return $postType->ancestorsAndSelf()->get();
    }

    public function getPostTypeTree(PostType $postType)
    {

    }

    public function deletePostType(PostType $postType)
    {
        if ($postType->is_required) {
            throw new Exception("Bạn không thể xoá chuyên mục này.");
        }

        if ($postType->posts()->count() > 0) {
            throw new Exception("Tồn tại các bài viết thuộc chuyên mục. Vui lòng xoá hoặc thay đổi chuyên mục của các bài viết này trước khi xoá chuyên mục.");
        }

        if ($postType->children()->count() > 0) {
            throw new Exception("Tồn tại các chuyên mục con của chuyên mục này. Vui lòng xoá hoặc di chuyển các chuyên mục con tới chuyên mục khác.");
        }

        $postType->delete();
    }
}
