<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateThreadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'content' => ['required', 'string'],
            'tag_id' => ['sometimes', 'nullable', 'integer', 'exists:tags,id'],
            'is_spoiler' => ['sometimes', 'boolean'],
        ];
    }
}
