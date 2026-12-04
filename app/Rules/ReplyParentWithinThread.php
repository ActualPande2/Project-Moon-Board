<?php

namespace App\Rules;

use App\Models\Reply;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ReplyParentWithinThread implements ValidationRule
{
    public function __construct(private int $threadId, private ?int $replyId = null) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($value === null || $value === '' || ! is_numeric($value)) {
            return;
        }

        $parent = Reply::query()
            ->where('thread_id', $this->threadId)
            ->whereKey((int) $value)
            ->first();

        if ($parent === null) {
            $fail('Choose an active comment in this discussion.');

            return;
        }

        if ($this->replyId === null) {
            return;
        }

        $ancestorId = (int) $parent->getKey();
        $visitedAncestorIds = [];

        while ($ancestorId !== 0 && ! in_array($ancestorId, $visitedAncestorIds, true)) {
            if ($ancestorId === $this->replyId) {
                $fail('A comment cannot be moved under itself or one of its descendants.');

                return;
            }

            $visitedAncestorIds[] = $ancestorId;
            $parentId = Reply::withTrashed()->whereKey($ancestorId)->value('parent_id');
            $ancestorId = $parentId === null ? 0 : (int) $parentId;
        }
    }
}
