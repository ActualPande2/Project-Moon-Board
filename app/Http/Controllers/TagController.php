<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\View\View;

class TagController extends Controller
{
    public function index(): View
    {
        $tags = Tag::withCount('threads')->orderBy('name')->get();

        return view('tags.index', compact('tags'));
    }

    public function show(Tag $tag): View
    {
        $threads = $tag->threads()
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

        return view('tags.show', compact('tag', 'threads'));
    }
}
