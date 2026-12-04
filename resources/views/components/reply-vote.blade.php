@props(['reply'])

@php
    $score = (int) ($reply->votes_sum_vote_type ?? 0);
    $userVote = (int) ($reply->votes->first()?->vote_type ?? 0);
    $voteRoute = route('threads.replies.votes.store', [$reply->thread_id, $reply]);
@endphp

<div class="discussion-vote discussion-vote--reply" data-vote-control aria-label="Vote on comment">
    @auth
        <form method="POST" action="{{ $voteRoute }}" class="discussion-vote__form" data-vote-form>
            @csrf
            <input type="hidden" name="vote_type" value="1">
            <button
                type="submit"
                class="discussion-vote__button{{ $userVote === 1 ? ' is-active' : '' }}"
                data-vote-button
                aria-label="Upvote comment"
                aria-pressed="{{ $userVote === 1 ? 'true' : 'false' }}"
            >
                <span aria-hidden="true">▲</span>
            </button>
        </form>
    @else
        <a href="{{ route('login') }}" class="discussion-vote__button" aria-label="Log in to upvote this comment">
            <span aria-hidden="true">▲</span>
        </a>
    @endauth

    <span class="discussion-vote__score" data-vote-score aria-live="polite">{{ $score }}</span>

    @auth
        <form method="POST" action="{{ $voteRoute }}" class="discussion-vote__form" data-vote-form>
            @csrf
            <input type="hidden" name="vote_type" value="-1">
            <button
                type="submit"
                class="discussion-vote__button{{ $userVote === -1 ? ' is-active' : '' }}"
                data-vote-button
                aria-label="Downvote comment"
                aria-pressed="{{ $userVote === -1 ? 'true' : 'false' }}"
            >
                <span aria-hidden="true">▼</span>
            </button>
        </form>
    @else
        <a href="{{ route('login') }}" class="discussion-vote__button" aria-label="Log in to downvote this comment">
            <span aria-hidden="true">▼</span>
        </a>
    @endauth
</div>
