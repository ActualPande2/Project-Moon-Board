<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTagRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Http\Requests\UpdateTagRequest;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminLookupController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()->withCount('threads')->orderBy('name')->get();

        return view('admin.communities', compact('categories'));
    }

    public function tags(): View
    {
        $tags = Tag::query()
            ->withCount('threads')
            ->orderByRaw('LOWER(name)')
            ->orderBy('name')
            ->get();

        return view('admin.tags', compact('tags'));
    }

    public function updateCategory(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update($request->validated());

        return redirect()->route('admin.lookups.index')->with('status', 'Community updated.');
    }

    public function destroyCategory(Category $category): RedirectResponse
    {
        if ($category->threads()->withTrashed()->exists()) {
            return redirect()->route('admin.lookups.index')
                ->with('status', 'A community with discussions cannot be deleted.');
        }

        return redirect()->route('admin.lookups.index')
            ->with('status', 'The three game communities are fixed and cannot be deleted.');
    }

    public function storeTag(StoreTagRequest $request): RedirectResponse
    {
        Tag::query()->create($request->validated());

        return redirect()->route('admin.tags.index')->with('status', 'Tag created.');
    }

    public function updateTag(UpdateTagRequest $request, Tag $tag): RedirectResponse
    {
        $tag->update($request->validated());

        return redirect()->route('admin.tags.index')->with('status', 'Tag updated.');
    }

    public function destroyTag(Tag $tag): RedirectResponse
    {
        $tag->delete();

        return redirect()->route('admin.tags.index')->with('status', 'Tag deleted.');
    }
}
