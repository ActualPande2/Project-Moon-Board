@auth
    @php($isBookmarked = (bool) $thread->is_bookmarked)
    <form
        action="{{ $isBookmarked ? route('threads.bookmarks.destroy', $thread) : route('threads.bookmarks.store', $thread) }}"
        method="POST"
        class="discussion-bookmark-form"
    >
        @csrf
        @if ($isBookmarked)
            @method('DELETE')
        @else
            @method('PUT')
        @endif
        <button class="discussion-bookmark-button{{ $isBookmarked ? ' is-bookmarked' : '' }}" type="submit" aria-pressed="{{ $isBookmarked ? 'true' : 'false' }}">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6.5 3.75h11A1.75 1.75 0 0 1 19.25 5.5v15L12 16.25 4.75 20.5v-15A1.75 1.75 0 0 1 6.5 3.75Z"/></svg>
            <span>{{ $isBookmarked ? 'Saved' : 'Save' }}</span>
        </button>
    </form>
@endauth
