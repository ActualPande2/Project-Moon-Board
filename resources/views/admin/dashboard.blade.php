@extends('layouts.discussion')

@section('title', 'Admin overview — Project Moon Board')

@section('content')
    <main class="discussion-page admin-page">
        @include('admin.partials.navigation', ['active' => 'overview'])

        <section class="discussion-directory admin-panel" aria-labelledby="admin-overview-title">
            <p class="discussion-kicker">ADMINISTRATION</p>
            <h1 id="admin-overview-title">Overview</h1>

            <div class="admin-stat-grid">
                <article class="discussion-side-card"><span>Total users</span><strong>{{ number_format($statistics['users']) }}</strong></article>
                <article class="discussion-side-card"><span>Total threads</span><strong>{{ number_format($statistics['threads']) }}</strong></article>
                <article class="discussion-side-card"><span>Total replies</span><strong>{{ number_format($statistics['replies']) }}</strong></article>
                <article class="discussion-side-card"><span>Total reports</span><strong>{{ number_format($statistics['reports']) }}</strong></article>
            </div>

            <section class="admin-section" aria-labelledby="recent-activity-title">
                <h2 id="recent-activity-title">Recent activity</h2>
                <div class="admin-activity-grid">
                    <div>
                        <h3>Recent discussions</h3>
                        @forelse ($recentThreads as $thread)
                            <a class="admin-activity-item" href="{{ route('threads.show', $thread) }}">
                                <span>{{ $thread->title }}</span>
                                <small>u/{{ $thread->user->name }} · pm/{{ $thread->category->community_handle }} · {{ $thread->created_at->diffForHumans() }}</small>
                            </a>
                        @empty
                            <p class="admin-muted">No discussions yet.</p>
                        @endforelse
                    </div>
                    <div>
                        <h3>Recent replies</h3>
                        @forelse ($recentReplies as $reply)
                            <a class="admin-activity-item" href="{{ route('threads.show', $reply->thread) }}#comments">
                                <span>{{ \Illuminate\Support\Str::limit($reply->content, 100) }}</span>
                                <small>u/{{ $reply->user->name }} · {{ $reply->thread->title }} · {{ $reply->created_at->diffForHumans() }}</small>
                            </a>
                        @empty
                            <p class="admin-muted">No replies yet.</p>
                        @endforelse
                    </div>
                </div>
            </section>
        </section>
    </main>
@endsection
