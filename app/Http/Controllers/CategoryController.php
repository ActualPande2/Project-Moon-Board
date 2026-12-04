<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function show(Category $category): View
    {
        $category->loadCount([
            'replies' => function (Builder $query): void {
                $query->withTrashed();
            },
        ]);

        $otherCommunities = Category::query()
            ->where('id', '!=', $category->getKey())
            ->orderBy('name')
            ->get();

        $threads = $category->threads()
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

        return view('categories.show', compact('category', 'otherCommunities', 'threads'));
    }
}
