<?php

namespace App\Http\Requests\Api\Comment;

use Illuminate\Foundation\Http\FormRequest;

class BulkUpdateCommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ids' => 'required|array|min:1',
            'ids.*' => 'required|string|exists:comments,id',
            'status' => 'required|in:pending,approved,rejected',
        ];
    }

    public function messages(): array
    {
        return [
            'ids.required' => 'The comment IDs are required.',
            'ids.array' => 'The comment IDs must be an array.',
            'ids.min' => 'At least one comment ID must be provided.',
            'ids.*.required' => 'Each comment ID is required.',
            'ids.*.exists' => 'One or more selected comments do not exist.',
            'status.required' => 'The status is required.',
            'status.in' => 'The status must be one of: pending, approved, rejected.',
        ];
    }
}
