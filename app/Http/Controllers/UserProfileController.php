<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfileRequest;
use App\Models\Reply;
use App\Models\Thread;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserProfileController extends Controller
{
    public function own(Request $request): View
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        return $this->profile($user, true, (string) $request->query('tab', 'overview'));
    }

    public function show(User $user, Request $request): View
    {
        return $this->profile(
            $user,
            (int) auth()->id() === (int) $user->getKey(),
            (string) $request->query('tab', 'overview'),
        );
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        $validated = $request->validated();
        $newPassword = $validated['password'] ?? null;
        unset($validated['password'], $validated['password_confirmation']);

        $user->fill($validated);

        if ($newPassword !== null) {
            $user->password = $newPassword;
        }

        $user->save();

        return redirect()->route('profile.show')->with('status', 'Profile updated.');
    }

    public function destroyThread(Thread $thread): RedirectResponse
    {
        $this->authorize('delete-thread', $thread);
        $thread->forceDelete();

        return redirect()->route('profile.show')->with('status', 'Discussion deleted.');
    }

    private function profile(User $user, bool $isOwnProfile, string $requestedTab): View
    {
        $user->loadCount([
            'threads',
            'replies' => function (Builder $query): void {
                $query->withTrashed();
            },
        ]);

        $availableTabs = ['overview', 'posts', 'comments'];

        if ($isOwnProfile) {
            $availableTabs = ['overview', 'posts', 'comments', 'bookmarks', 'upvoted', 'downvoted'];
        }

        $activeTab = in_array($requestedTab, $availableTabs, true) ? $requestedTab : 'overview';
        $commentsCount = $user->replies()->withTrashed()->whereNull('parent_id')->count();
        $nestedRepliesCount = $user->replies()->withTrashed()->whereNotNull('parent_id')->count();
        $bookmarksCount = $isOwnProfile ? $user->bookmarkedThreads()->count() : 0;
        $upvotedCount = $isOwnProfile ? $user->threadVotes()->where('vote_type', 1)->count() : 0;
        $downvotedCount = $isOwnProfile ? $user->threadVotes()->where('vote_type', -1)->count() : 0;

        $makeThreadQuery = function (bool $onlyProfileUserThreads = true) use ($user): Builder {
            $query = Thread::query();

            if ($onlyProfileUserThreads) {
                $query->where('user_id', $user->getKey());
            }

            return $query
                ->withBookmarkStatus(auth()->id())
                ->with([
                    'user',
                    'category',
                    'tags',
                    'votes' => function (HasMany $query): void {
                        $query->where('user_id', auth()->id());
                    },
                ])
                ->withCount([
                    'replies' => function (Builder $query): void {
                        $query->withTrashed();
                    },
                ])
                ->withSum('votes', 'vote_type');
        };

        $makeVoteQuery = function (int $voteType) use ($makeThreadQuery, $user): Builder {
            return $makeThreadQuery(false)->whereHas('votes', function (Builder $query) use ($user, $voteType): void {
                $query->where('user_id', $user->getKey())
                    ->where('vote_type', $voteType);
            });
        };

        $threads = collect();
        $comments = collect();
        $overviewActivities = collect();

        if ($activeTab === 'overview') {
            $threads = $makeThreadQuery()->latest()->get();
            $comments = $user->replies()
                ->withTrashed()
                ->whereNull('parent_id')
                ->with(['thread.category'])
                ->latest()
                ->get();
            $replies = $user->replies()
                ->withTrashed()
                ->whereNotNull('parent_id')
                ->with(['thread.category'])
                ->latest()
                ->get();

            $upvotedThreads = collect();
            $downvotedThreads = collect();

            if ($isOwnProfile) {
                $upvotedThreads = $makeVoteQuery(1)->latest()->get();
                $downvotedThreads = $makeVoteQuery(-1)->latest()->get();
            }

            $overviewActivities = collect()
                ->concat($threads->map(fn (Thread $thread): array => [
                    'type' => 'post',
                    'item' => $thread,
                    'activity_at' => $thread->created_at?->getTimestamp() ?? 0,
                ]))
                ->concat($comments->map(fn (Reply $comment): array => [
                    'type' => 'comment',
                    'item' => $comment,
                    'activity_at' => $comment->created_at?->getTimestamp() ?? 0,
                ]))
                ->concat($replies->map(fn (Reply $reply): array => [
                    'type' => 'reply',
                    'item' => $reply,
                    'activity_at' => $reply->created_at?->getTimestamp() ?? 0,
                ]))
                ->concat($upvotedThreads->map(fn (Thread $thread): array => [
                    'type' => 'upvote',
                    'item' => $thread,
                    'activity_at' => $thread->created_at?->getTimestamp() ?? 0,
                ]))
                ->concat($downvotedThreads->map(fn (Thread $thread): array => [
                    'type' => 'downvote',
                    'item' => $thread,
                    'activity_at' => $thread->created_at?->getTimestamp() ?? 0,
                ]))
                ->sortByDesc('activity_at')
                ->values();
        } elseif ($activeTab === 'posts') {
            $threads = $makeThreadQuery()->latest()->paginate(10)->withQueryString();
        } elseif ($activeTab === 'comments') {
            $comments = $user->replies()
                ->withTrashed()
                ->whereNull('parent_id')
                ->with(['thread.category'])
                ->latest()
                ->paginate(15)
                ->withQueryString();
        } elseif ($activeTab === 'bookmarks') {
            $threads = $user->bookmarkedThreads()
                ->withBookmarkStatus(auth()->id())
                ->with([
                    'user',
                    'category',
                    'tags',
                    'votes' => function (HasMany $query): void {
                        $query->where('user_id', auth()->id());
                    },
                ])
                ->withCount([
                    'replies' => function (Builder $query): void {
                        $query->withTrashed();
                    },
                ])
                ->withSum('votes', 'vote_type')
                ->orderByDesc('thread_bookmarks.bookmarked_at')
                ->paginate(10)
                ->withQueryString();
        } elseif ($activeTab === 'upvoted') {
            $threads = $makeVoteQuery(1)->latest()->paginate(10)->withQueryString();
        } elseif ($activeTab === 'downvoted') {
            $threads = $makeVoteQuery(-1)->latest()->paginate(10)->withQueryString();
        }

        return view('users.profile', compact(
            'user',
            'threads',
            'comments',
            'overviewActivities',
            'isOwnProfile',
            'activeTab',
            'commentsCount',
            'nestedRepliesCount',
            'bookmarksCount',
            'upvotedCount',
            'downvotedCount',
        ));
    }
}
