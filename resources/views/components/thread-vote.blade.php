@props(['thread'])

@php
    $score = (int) ($thread->votes_sum_vote_type ?? 0);
    $userVote = (int) ($thread->votes->first()?->vote_type ?? 0);
@endphp

<div class="discussion-vote" data-vote-control aria-label="Vote on {{ $thread->title }}">
    @auth
        <form method="POST" action="{{ route('threads.votes.store', $thread) }}" class="discussion-vote__form" data-vote-form>
            @csrf
            <input type="hidden" name="vote_type" value="1">
            <button
                type="submit"
                class="discussion-vote__button{{ $userVote === 1 ? ' is-active' : '' }}"
                data-vote-button
                aria-label="Upvote"
                aria-pressed="{{ $userVote === 1 ? 'true' : 'false' }}"
            >
                <span aria-hidden="true">▲</span>
            </button>
        </form>
    @else
        <a href="{{ route('login') }}" class="discussion-vote__button" aria-label="Log in to upvote">
            <span aria-hidden="true">▲</span>
        </a>
    @endauth

    <span class="discussion-vote__score" data-vote-score aria-live="polite">{{ $score }}</span>

    @auth
        <form method="POST" action="{{ route('threads.votes.store', $thread) }}" class="discussion-vote__form" data-vote-form>
            @csrf
            <input type="hidden" name="vote_type" value="-1">
            <button
                type="submit"
                class="discussion-vote__button{{ $userVote === -1 ? ' is-active' : '' }}"
                data-vote-button
                aria-label="Downvote"
                aria-pressed="{{ $userVote === -1 ? 'true' : 'false' }}"
            >
                <span aria-hidden="true">▼</span>
            </button>
        </form>
    @else
        <a href="{{ route('login') }}" class="discussion-vote__button" aria-label="Log in to downvote">
            <span aria-hidden="true">▼</span>
        </a>
    @endauth
</div>
