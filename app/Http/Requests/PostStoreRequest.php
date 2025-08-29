<?php

namespace App\Http\Requests;

use App\Models\PostType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

use function PHPUnit\Framework\isEmpty;

class PostStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required',
            'content' => 'required',
            'post_type_id' => [
                'required',
                Rule::in(PostType::all()->pluck('id')),
            ],
            'slug' => [
                'required',
                'unique:posts',
                Rule::notIn(PostType::all()->pluck('slug')),
            ],
            'cover' => 'file|max:5000|mimes:jpeg,jpg,png',
            'description' => '',
        ];
    }

    protected function prepareForValidation()
    {
        
        $slug = $this->filled('slug') ?
            Str::slug($this->slug) : Str::slug($this->title);


        if(is_null($this->description)) {
            $this->merge([
                'description' => $this->getDescriptionFromContent($this->get('content')),
            ]);
        }

        $this->merge([
            'slug' => $slug,
        ]);
    }

    /**
     * @param String $content - Include HTML code
     * @return String post description
     */
    protected function getDescriptionFromContent($content) {
        $textContent = strip_tags($content);
        $textContent = html_entity_decode($textContent, ENT_QUOTES, 'UTF-8');
        $textContent = preg_replace('/\p{Zs}/u', ' ', $textContent);
        $description = mb_substr($textContent, 0, 255);

        return $description;
    }
}
