<?php

namespace App\Http\Requests\Api\Comment;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|max:255',
            'content' => 'sometimes|required|string|min:3',
            'status' => 'sometimes|required|in:pending,approved,rejected',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Your name is required.',
            'name.max' => 'Your name may not exceed 255 characters.',
            'email.required' => 'Your email address is required.',
            'email.email' => 'Please provide a valid email address.',
            'email.max' => 'Your email may not exceed 255 characters.',
            'content.required' => 'The comment content is required.',
            'content.min' => 'The comment must be at least 3 characters long.',
            'status.required' => 'The comment status is required.',
            'status.in' => 'The status must be one of: pending, approved, rejected.',
        ];
    }
}
