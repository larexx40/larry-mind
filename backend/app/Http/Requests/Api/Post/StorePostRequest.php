<?php

namespace App\Http\Requests\Api\Post;

use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'excerpt' => 'nullable|string',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'category_id' => 'required|exists:categories,id',
            'status' => 'nullable|in:draft,published',
            'is_featured' => 'nullable|boolean',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'The title field is required.',
            'title.max' => 'The title may not be greater than 255 characters.',
            'content.required' => 'The content field is required.',
            'featured_image.image' => 'The featured image must be an image.',
            'featured_image.mimes' => 'The featured image must be a file of type: jpeg, png, jpg, gif.',
            'featured_image.max' => 'The featured image may not be greater than 2MB.',
            'category_id.required' => 'The category field is required.',
            'category_id.exists' => 'The selected category is invalid.',
            'status.in' => 'The status must be either draft or published.',
            'is_featured.boolean' => 'The is featured field must be true or false.',
            'meta_title.max' => 'The meta title may not be greater than 255 characters.',
        ];
    }
}
