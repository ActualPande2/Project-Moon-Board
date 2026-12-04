<?php

namespace App\Http\Requests;

use App\Models\Reply;
use App\Models\Thread;
use App\Models\User;
use App\Rules\ReplyParentWithinThread;
use Illuminate\Foundation\Http\FormRequest;

class UpdateReplyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() instanceof User;
    }

    public function rules(): array
    {
        $thread = $this->route('thread');
        $threadId = $thread instanceof Thread ? (int) $thread->getKey() : (int) $thread;
        $reply = $this->route('reply');
        $replyId = $reply instanceof Reply ? (int) $reply->getKey() : (int) $reply;

        return [
            'content' => ['required', 'string'],
            'parent_id' => [
                'sometimes',
                'nullable',
                'integer',
                new ReplyParentWithinThread($threadId, $replyId),
            ],
        ];
    }
}
