<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class PostTypeStoreRequest extends FormRequest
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
            'name' => 'required',
            'slug' => 'unique:post_types',
        ];
    }

    public function prepareForValidation(): void
    {
        $slug = $this->filled('slug') ?
            Str::slug($this->slug) : Str::slug($this->name);

        $this->merge([
            'slug' => $slug,
        ]);
    }
}
