<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreThreadRequest;
use App\Http\Requests\UpdateThreadRequest;
use App\Models\Category;
use App\Models\Reply;
use App\Models\Tag;
use App\Models\Thread;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class ThreadController extends Controller
{
    public function index(): View
    {
        $threads = Thread::query()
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
            ->latest()
            ->paginate(15);
        $categories = Category::withCount('threads')->orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('threads.index', compact('threads', 'categories', 'tags'));
    }

    public function create(Category $category): View
    {
        $tags = Tag::orderBy('name')->get();

        return view('threads.create', compact('category', 'tags'));
    }

    public function store(StoreThreadRequest $request, Category $category): RedirectResponse
    {
        $validated = $request->validated();
        $tagSyncData = $this->makeTagSyncData(
            isset($validated['tag_id']) ? (int) $validated['tag_id'] : null,
        );

        unset($validated['tag_id']);
        $validated['category_id'] = $category->getKey();

        $thread = $request->user()->threads()->create($validated);
        $thread->tags()->syncWithoutDetaching($tagSyncData);

        return redirect()->route('threads.show', $thread)
            ->with('status', 'Thread created.');
    }

    public function show(Thread $thread): View
    {
        $thread->load([
            'user',
            'category',
            'tags',
            'votes' => function (HasMany $query): void {
                $query->where('user_id', auth()->id());
            },
        ]);
        $thread->loadExists([
            'bookmarkers as is_bookmarked' => function (Builder $query): void {
                $query->where('users.id', auth()->id() ?? 0);
            },
        ]);
        $thread->loadSum('votes', 'vote_type');

        $replies = $thread->replies()
            ->withTrashed()
            ->with([
                'user',
                'votes' => function (HasMany $query): void {
                    $query->where('user_id', auth()->id());
                },
            ])
            ->withSum('votes', 'vote_type')
            ->oldest()
            ->get();

        /**
         * Keeping deleted replies in the map preserves their descendants in the conversation tree.
         * The zero key represents top-level replies, whose parent_id is null.
         *
         * @var Collection<int, Collection<int, Reply>> $replyGroups
         */
        $replyGroups = $replies->groupBy(
            function (Reply $reply): int {
                return (int) ($reply->parent_id ?? 0);
            },
        );

        $rootReplies = $replyGroups->get(0, collect());
        $replyCount = $replies->count();

        return view('threads.show', compact('thread', 'replyGroups', 'rootReplies', 'replyCount'));
    }

    public function edit(Thread $thread): View
    {
        $this->authorize('manage-thread', $thread);

        $thread->load(['category', 'tags']);
        $tags = Tag::orderBy('name')->get();

        return view('threads.edit', compact('thread', 'tags'));
    }

    public function update(UpdateThreadRequest $request, Thread $thread): RedirectResponse
    {
        $this->authorize('manage-thread', $thread);

        $validated = $request->validated();
        $tagSyncData = $this->makeTagSyncData(
            isset($validated['tag_id']) ? (int) $validated['tag_id'] : null,
        );

        unset($validated['tag_id']);

        $thread->update($validated);

        if ($tagSyncData === []) {
            $thread->tags()->detach();
        } else {
            $selectedTagId = (int) array_key_first($tagSyncData);
            $existingTagIds = $thread->tags()
                ->pluck('tags.id')
                ->map(fn (mixed $tagId): int => (int) $tagId)
                ->all();

            if (in_array($selectedTagId, $existingTagIds, true)) {
                $thread->tags()->updateExistingPivot($selectedTagId, ['is_primary' => true]);
            } else {
                $thread->tags()->sync($tagSyncData);
            }
        }

        return redirect()->route('threads.show', $thread)
            ->with('status', 'Thread updated.');
    }

    public function destroy(Thread $thread): RedirectResponse
    {
        $this->authorize('delete-thread', $thread);
        // Hard deletion lets the database cascade through the thread's replies and related votes.
        $thread->forceDelete();

        return redirect()->route('threads.index')
            ->with('status', 'Thread deleted.');
    }

    /**
     * @return array<int, array{is_primary: bool}>
     */
    private function makeTagSyncData(?int $tagId): array
    {
        if ($tagId === null) {
            return [];
        }

        return [$tagId => ['is_primary' => true]];
    }
}
