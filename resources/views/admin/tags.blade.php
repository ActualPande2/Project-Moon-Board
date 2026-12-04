@extends('layouts.discussion')

@section('title', 'Tag management — Project Moon Board')

@section('content')
    <main class="discussion-page admin-page">
        @include('admin.partials.navigation', ['active' => 'tags'])

        <section class="discussion-directory admin-panel" aria-labelledby="admin-tags-title">
            <p class="discussion-kicker">ADMINISTRATION</p>
            <h1 id="admin-tags-title">Tag management</h1>

            @if ($errors->any())
                <div class="admin-lookups__errors" role="alert">@foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>
            @endif

            <form action="{{ route('admin.tags.store') }}" method="POST" class="admin-create-form">
                @csrf
                <label class="theatre-form-field"><span>Tag name</span><input class="theatre-input" type="text" name="name" value="{{ old('name') }}" maxlength="255" required></label>
                <button class="theatre-action" type="submit">Add tag</button>
            </form>

            <div class="admin-tag-list">
                @php($tagColumns = $tags->chunk(max(1, (int) ceil($tags->count() / 2))))
                @foreach ($tagColumns as $tagColumn)
                    <div class="admin-tag-column">
                        @foreach ($tagColumn as $tag)
                            <article class="admin-tag-item">
                                <div class="admin-tag-row">
                                    <span class="admin-tag-row__mark" aria-hidden="true">#</span>
                                    <strong>{{ $tag->name }}</strong>
                                    <span class="admin-tag-row__count">{{ $tag->threads_count }} {{ $tag->threads_count === 1 ? 'post' : 'posts' }}</span>
                                    <div class="admin-tag-row__actions">
                                        <button
                                            class="admin-icon-button"
                                            type="button"
                                            data-admin-tag-edit="{{ $tag->id }}"
                                            aria-controls="edit-tag-{{ $tag->id }}"
                                            aria-expanded="false"
                                            aria-label="Edit {{ $tag->name }}"
                                            title="Edit tag"
                                        >
                                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"/></svg>
                                        </button>
                                        <form action="{{ route('admin.tags.destroy', $tag) }}" method="POST" onsubmit="return confirm('Delete this tag?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="admin-icon-button admin-icon-button--delete" type="submit" aria-label="Delete {{ $tag->name }}" title="Delete tag">
                                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="m19 6-1 14H6L5 6"/><path d="M10 11v5M14 11v5"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                <form id="edit-tag-{{ $tag->id }}" action="{{ route('admin.tags.update', $tag) }}" method="POST" class="admin-tag-edit-form" hidden>
                                    @csrf
                                    @method('PUT')
                                    <label class="theatre-form-field" for="tag-name-{{ $tag->id }}"><span>Tag name</span><input class="theatre-input" id="tag-name-{{ $tag->id }}" type="text" name="name" value="{{ $tag->name }}" maxlength="255" required></label>
                                    <div class="admin-lookup-actions">
                                        <button class="theatre-action" type="submit">Save tag</button>
                                        <button class="theatre-action theatre-action--ghost" type="button" data-admin-tag-cancel="{{ $tag->id }}">Cancel</button>
                                    </div>
                                </form>
                            </article>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </section>
    </main>
@endsection
