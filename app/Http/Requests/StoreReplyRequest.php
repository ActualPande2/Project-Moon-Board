<?php

namespace App\Http\Requests;

use App\Models\Thread;
use App\Models\User;
use App\Rules\ReplyParentWithinThread;
use Illuminate\Foundation\Http\FormRequest;

class StoreReplyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() instanceof User;
    }

    public function rules(): array
    {
        $thread = $this->route('thread');
        $threadId = $thread instanceof Thread ? (int) $thread->getKey() : (int) $thread;

        return [
            'content' => ['required', 'string'],
            'parent_id' => [
                'nullable',
                'integer',
                new ReplyParentWithinThread($threadId),
            ],
        ];
    }
}
