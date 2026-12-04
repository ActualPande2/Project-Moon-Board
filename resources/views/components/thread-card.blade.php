@props(['thread', 'communityHandle' => null, 'showManagement' => false, 'communityLink' => false])

@php
    $communityHandle ??= $thread->category->community_handle;
    $authorInitial = strtoupper(substr($thread->user->name, 0, 1));
@endphp

<article class="discussion-post discussion-post--clickable{{ $showManagement ? ' discussion-post--profile' : '' }}">
    <a
        class="discussion-post__stretched-link"
        href="{{ route('threads.show', $thread) }}"
        aria-label="Open discussion: {{ $thread->title }}"
    ></a>

    <x-thread-vote :thread="$thread" />

    @auth
        <details class="discussion-overflow-menu discussion-overflow-menu--card">
            <summary aria-label="Discussion actions">
                <span aria-hidden="true">⋯</span>
            </summary>
            <div class="discussion-overflow-menu__panel">
                @can('manage-thread', $thread)
                    <a href="{{ route('threads.edit', $thread) }}">Edit discussion</a>
                @endcan
                @can('delete-thread', $thread)
                    <form method="POST" action="{{ $showManagement ? route('profile.threads.destroy', $thread) : route('threads.destroy', $thread) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Delete discussion</button>
                    </form>
                @endcan
                @if ((int) auth()->id() !== (int) $thread->user_id)
                    <x-report-action reportable-type="thread" :reportable-id="$thread->getKey()" label="post" />
                @endif
            </div>
        </details>
    @endauth

    <div class="discussion-post__body">
        <div class="discussion-post__meta">
            <span class="discussion-post__avatar" aria-hidden="true">{{ $authorInitial }}</span>
            <a class="discussion-post__author" href="{{ route('users.show', $thread->user) }}">u/{{ $thread->user->name }}</a>
            <span aria-hidden="true">·</span>
            <time datetime="{{ $thread->created_at->toIso8601String() }}">{{ $thread->created_at->diffForHumans() }}</time>
        </div>

        <h3 class="discussion-post__title">{{ $thread->title }}</h3>

        @if ($thread->tags->isNotEmpty() || $thread->is_spoiler)
            <div class="discussion-post__tags" aria-label="Post tags">
                @foreach ($thread->tags as $tag)
                    <span class="discussion-tag{{ $tag->pivot->is_primary ? ' discussion-tag--primary' : '' }}">{{ $tag->name }}</span>
                @endforeach
                @if ($thread->is_spoiler)
                    <span class="discussion-spoiler-badge">Spoiler</span>
                @endif
            </div>
        @endif

        @if ($thread->is_spoiler)
            <details class="discussion-spoiler">
                <summary>Reveal spoiler</summary>
                <p class="discussion-post__excerpt">{{ $thread->excerpt }}</p>
            </details>
        @else
            <p class="discussion-post__excerpt">{{ $thread->excerpt }}</p>
        @endif

        <div class="discussion-post__actions">
            <a href="{{ route('threads.show', $thread) }}#comments">
                <span aria-hidden="true">▤</span>
                {{ $thread->replies_count }} {{ $thread->replies_count === 1 ? 'comment' : 'comments' }}
            </a>
            @if ($communityLink)
                <a
                    class="discussion-post__community"
                    href="{{ route('categories.show', $thread->category) }}"
                    @if ($thread->category->name === 'Lobotomy Corporation') data-lobcorp-link @endif
                >pm/{{ $communityHandle }}</a>
            @else
                <span class="discussion-post__community">pm/{{ $communityHandle }}</span>
            @endif
            <x-thread-bookmark :thread="$thread" />
        </div>
    </div>
</article>
