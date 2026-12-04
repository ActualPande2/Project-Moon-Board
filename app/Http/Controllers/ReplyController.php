<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReplyRequest;
use App\Http\Requests\UpdateReplyRequest;
use App\Models\Reply;
use App\Models\Thread;
use Illuminate\Http\RedirectResponse;

class ReplyController extends Controller
{
    public function store(StoreReplyRequest $request, Thread $thread): RedirectResponse
    {
        $validated = $request->validated();

        $request->user()->replies()->create([
            'thread_id' => $thread->getKey(),
            'parent_id' => $validated['parent_id'] ?? null,
            'content' => $validated['content'],
        ]);

        return redirect()->route('threads.show', $thread)
            ->with('status', 'Reply posted.');
    }

    public function update(UpdateReplyRequest $request, Thread $thread, Reply $reply): RedirectResponse
    {
        $this->authorize('manage-reply', $reply);
        $reply->update($request->validated());

        return redirect()->route('threads.show', $thread)
            ->with('status', 'Reply updated.');
    }

    public function destroy(Thread $thread, Reply $reply): RedirectResponse
    {
        $this->authorize('delete-reply', $reply);
        // Soft deletion keeps the reply row so its descendants remain attached to the tombstone.
        $reply->delete();

        return redirect()->route('threads.show', $thread)
            ->with('status', 'Reply deleted.');
    }
}
