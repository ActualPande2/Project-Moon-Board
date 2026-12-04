@php
    $parentThread = $reply->thread;
    $replyKind = $reply->parent_id === null ? 'Comment' : 'Reply';
@endphp

<article class="discussion-profile-reply{{ $reply->trashed() ? ' is-deleted' : '' }}">
    <div class="discussion-profile-reply__meta">
        <strong>{{ $replyKind }}</strong>
        <span>{{ $reply->created_at->diffForHumans() }}</span>
    </div>
    @if ($parentThread)
        <a class="discussion-profile-reply__thread" href="{{ route('threads.show', $parentThread) }}#comments">
            {{ $parentThread->title }} · pm/{{ $parentThread->category->community_handle }}
        </a>
    @endif
    <p>{{ $reply->trashed() ? '[Deleted Comment]' : \Illuminate\Support\Str::limit($reply->content, 280) }}</p>
</article>
