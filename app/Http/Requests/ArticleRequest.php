<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'in:draft,published'],
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Article title is required',
            'content.required' => 'Article content is required',
            'category_id.required' => 'Please select a category',
            'user_id.exists' => 'Invalid user selected',
            'category_id.exists' => 'Invalid category selected',
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'Article Title',
            'content' => 'Article Content',
            'category_id' => 'Category',
            'user_id' => 'Author',
        ];
    }
}
