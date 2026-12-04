<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreReportRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() instanceof User;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'reportable_type' => ['required', Rule::in(['thread', 'reply'])],
            'reportable_id' => ['required', 'integer', 'min:1'],
            'reason' => ['required', Rule::in(['spam', 'harassment', 'hate', 'inappropriate', 'other'])],
            'details' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
