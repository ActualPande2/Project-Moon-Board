@php
    $isEditing = isset($thread);
    $postingCategory = $isEditing ? $thread->category : $category;
    $selectedTagId = old('tag_id', $isEditing ? $thread->tags->first()?->getKey() : null);
    $selectedTag = $tags->firstWhere('id', $selectedTagId);
@endphp

<form
    method="POST"
    action="{{ $isEditing ? route('threads.update', $thread) : route('categories.threads.store', $postingCategory) }}"
    class="discussion-editor"
>
    @csrf
    @if ($isEditing)
        @method('PUT')
    @endif

    <div class="discussion-editor__community">
        <span>Posting in</span>
        <strong>pm/{{ $postingCategory->community_handle }}</strong>
    </div>

    <div class="discussion-editor__field">
        <label for="thread-title">Title</label>
        <input
            id="thread-title"
            name="title"
            type="text"
            maxlength="150"
            value="{{ old('title', $thread->title ?? '') }}"
            class="theatre-input"
            required
        >
        @error('title')
            <p class="theatre-form-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="discussion-editor__tag-tools">
        <div class="discussion-tag-picker" data-tag-picker>
            <button class="discussion-tag-picker__trigger" type="button" data-tag-picker-open>
                <span aria-hidden="true">♧</span>
                <span data-tag-picker-trigger-label>{{ $selectedTag?->name ?? 'Add tags' }}</span>
            </button>

            <dialog
                class="discussion-tag-dialog"
                data-tag-dialog
                aria-labelledby="discussion-tag-dialog-title"
                aria-describedby="discussion-tag-dialog-description"
            >
                <header class="discussion-tag-dialog__header">
                    <div>
                        <h2 id="discussion-tag-dialog-title">Add tags</h2>
                        <p id="discussion-tag-dialog-description">Choose one tag for this post.</p>
                    </div>
                    <button
                        class="discussion-tag-dialog__close"
                        type="button"
                        data-tag-picker-cancel
                        aria-label="Close tag picker"
                    >×</button>
                </header>

                <fieldset class="discussion-tag-picker__list">
                    <legend>Tags</legend>
                    <label class="discussion-tag-picker__option">
                        <input type="radio" name="tag_id" value="" @checked(blank($selectedTagId))>
                        <span class="discussion-tag-picker__option-name" data-tag-label>No tag</span>
                    </label>
                    @foreach ($tags as $tag)
                        <label class="discussion-tag-picker__option">
                            <input
                                type="radio"
                                name="tag_id"
                                value="{{ $tag->id }}"
                                @checked((string) $selectedTagId === (string) $tag->id)
                            >
                            <span class="discussion-tag discussion-tag-picker__option-name" data-tag-label>{{ $tag->name }}</span>
                        </label>
                    @endforeach
                </fieldset>

                <footer class="discussion-tag-dialog__actions">
                    <button class="discussion-button discussion-button--secondary" type="button" data-tag-picker-cancel>Cancel</button>
                    <button class="discussion-button" type="button" data-tag-picker-done>Add</button>
                </footer>
            </dialog>
        </div>

        <label class="discussion-spoiler-switch">
            <span>Spoiler</span>
            <input type="hidden" name="is_spoiler" value="0">
            <input
                type="checkbox"
                name="is_spoiler"
                value="1"
                @checked(old('is_spoiler', $thread->is_spoiler ?? false))
            >
            <span class="discussion-spoiler-switch__track" aria-hidden="true"></span>
        </label>
    </div>
    @error('tag_id')
        <p class="theatre-form-error">{{ $message }}</p>
    @enderror
    @error('is_spoiler')
        <p class="theatre-form-error">{{ $message }}</p>
    @enderror

    <div class="discussion-editor__field">
        <label for="thread-content">Post</label>
        <textarea id="thread-content" name="content" rows="9" class="theatre-input" required>{{ old('content', $thread->content ?? '') }}</textarea>
        @error('content')
            <p class="theatre-form-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="discussion-editor__actions">
        <a class="theatre-nav-link" href="{{ $isEditing ? route('threads.show', $thread) : route('threads.index') }}">Cancel</a>
        <button type="submit" class="theatre-action">{{ $isEditing ? 'Save changes' : 'Publish discussion' }}</button>
    </div>
</form>
