<?php

namespace App\Http\Controllers;

use App\Models\Thread;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ThreadBookmarkController extends Controller
{
    public function store(Request $request, Thread $thread): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        if (! $user->bookmarkedThreads()->where('threads.id', $thread->getKey())->exists()) {
            $user->bookmarkedThreads()->attach($thread->getKey(), ['bookmarked_at' => now()]);
        }

        return back()->with('status', 'Discussion added to your bookmarks.');
    }

    public function destroy(Request $request, Thread $thread): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        $user->bookmarkedThreads()->detach($thread->getKey());

        return back()->with('status', 'Discussion removed from your bookmarks.');
    }
}
