<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateArticleRequest extends FormRequest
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
        $articleId = $this->route('article')->id;

        return [
            'title'              => ['required', 'string', 'max:255'],
            'content'            => ['required', 'string'],
            'category_id'        => ['required', 'integer', 'exists:categories,id'],
            'tags'               => ['required', 'array', 'min:1'],
            'tags.*'             => ['string', 'max:100'],
            'featured_images'    => ['nullable', 'array'],
            'featured_images.*'  => ['image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
            'is_published'       => ['nullable', 'boolean'],
        ];
    }

    protected function prepareForValidation()
    {
        if ($this->has('tags') && is_string($this->tags)) {
            $this->merge([
                'tags' => array_filter(explode(',', $this->tags)),
            ]);
        }
    }
}
