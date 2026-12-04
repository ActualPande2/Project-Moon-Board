@extends('layouts.discussion')

@section('title', 'Content moderation — Project Moon Board')

@section('content')
    <main class="discussion-page admin-page">
        @include('admin.partials.navigation', ['active' => 'moderation'])

        <section class="discussion-directory admin-panel" aria-labelledby="admin-moderation-title">
            <p class="discussion-kicker">ADMINISTRATION</p>
            <h1 id="admin-moderation-title">Content moderation</h1>

            <nav class="admin-queue-tabs" aria-label="Content moderation queues">
                <a href="{{ route('admin.moderation.index', ['queue' => 'reported']) }}" @class(['is-active' => $queue === 'reported']) @if ($queue === 'reported') aria-current="page" @endif>Reported</a>
                @foreach ($categories as $category)
                    <a href="{{ route('admin.moderation.index', ['queue' => $category->id]) }}" @class(['is-active' => $selectedCategory?->is($category)]) @if ($selectedCategory?->is($category)) aria-current="page" @endif>{{ $category->name }}</a>
                @endforeach
                <a href="{{ route('admin.moderation.index', ['queue' => 'resolved']) }}" @class(['is-active' => $queue === 'resolved']) @if ($queue === 'resolved') aria-current="page" @endif>Resolved</a>
                <a href="{{ route('admin.moderation.index', ['queue' => 'discussions']) }}" @class(['is-active' => $queue === 'discussions']) @if ($queue === 'discussions') aria-current="page" @endif>Discussions</a>
            </nav>

            @if ($queue === 'discussions')
                <section class="admin-section" aria-labelledby="moderate-threads-title">
                    <div class="admin-queue-heading">
                        <div>
                            <h2 id="moderate-threads-title">All discussions</h2>
                            <p>Browse active posts across all game communities.</p>
                        </div>
                    </div>
                    <div class="admin-moderation-list">
                        @forelse ($threads as $thread)
                            <article class="admin-moderation-item admin-moderation-item--compact">
                                <div>
                                    <a class="admin-moderation-item__content" href="{{ route('threads.show', $thread) }}">{{ $thread->title }}</a>
                                    <span>u/{{ $thread->user->name }} · pm/{{ $thread->category->community_handle }} · {{ $thread->created_at->diffForHumans() }}</span>
                                </div>
                                <form method="POST" action="{{ route('admin.moderation.threads.destroy', $thread) }}" onsubmit="return confirm('Delete this discussion and its replies?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="theatre-action theatre-action--ghost" type="submit">Delete discussion</button>
                                </form>
                            </article>
                        @empty
                            <p class="admin-muted">No active discussions.</p>
                        @endforelse
                    </div>
                    {{ $threads->links() }}
                </section>
            @else
                <section class="admin-section" aria-labelledby="queue-title">
                    <div class="admin-queue-heading">
                        <div>
                            <h2 id="queue-title">
                                @if ($queue === 'resolved')
                                    Resolved reports
                                @elseif ($selectedCategory)
                                    {{ $selectedCategory->name }} report queue
                                @else
                                    Report queue
                                @endif
                            </h2>
                            <p>
                                @if ($queue === 'resolved')
                                    Previously approved, removed, or reviewed reports.
                                @elseif ($selectedCategory)
                                    Pending reports for pm/{{ $selectedCategory->community_handle }}.
                                @else
                                    All pending reports across the game communities.
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="admin-moderation-list">
                        @forelse ($reports as $report)
                            @php
                                $reportedContent = $report->reportable;
                                $reportedThread = $reportedContent instanceof \App\Models\Thread
                                    ? $reportedContent
                                    : ($reportedContent instanceof \App\Models\Reply ? $reportedContent->thread : null);
                                $reportedAuthor = $reportedContent?->user?->name ?? 'Unknown member';
                                $isThreadReport = $reportedContent instanceof \App\Models\Thread;
                                $contentType = $isThreadReport ? 'post' : 'reply';
                                $statusLabel = match ($report->status) {
                                    'approved' => 'Approved',
                                    'removed' => 'Removed',
                                    'reviewed' => 'Reviewed',
                                    'dismissed' => 'Dismissed',
                                    default => 'Pending',
                                };
                            @endphp
                            <article class="admin-moderation-item">
                                <div class="admin-moderation-item__heading">
                                    <div>
                                        <strong>{{ ucfirst($contentType) }} report</strong>
                                        <span>Reported by u/{{ $report->reporter->name }} · {{ $report->created_at->diffForHumans() }}</span>
                                    </div>
                                    <span class="admin-report-status admin-report-status--{{ $report->status }}">{{ $statusLabel }}</span>
                                </div>
                                <p><strong>Reason:</strong> {{ ucfirst(str_replace('_', ' ', $report->reason)) }}</p>
                                @if ($report->details)
                                    <p>{{ $report->details }}</p>
                                @endif

                                @if ($reportedContent)
                                    <p><strong>Author:</strong> u/{{ $reportedAuthor }}</p>
                                    <p><strong>Community:</strong> pm/{{ $reportedThread?->category?->community_handle ?? 'unknown' }}</p>
                                    <a class="admin-moderation-item__content" href="{{ route('threads.show', $reportedThread) }}{{ $isThreadReport ? '' : '#comments' }}">
                                        @if ($isThreadReport)
                                            {{ $reportedContent->title }}
                                        @else
                                            {{ \Illuminate\Support\Str::limit($reportedContent->content, 180) }}
                                        @endif
                                    </a>
                                @else
                                    <p class="admin-muted">The reported content is no longer available.</p>
                                @endif

                                @if ($report->status === 'pending' && $reportedContent)
                                    <div class="admin-moderation-item__actions">
                                        <form method="POST" action="{{ route('admin.moderation.reports.approve', $report) }}">
                                            @csrf
                                            <button class="theatre-action" type="submit">Approve</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.moderation.reports.remove', $report) }}" onsubmit="return confirm('Remove this reported {{ $contentType }}?')">
                                            @csrf
                                            <button class="theatre-action admin-remove-action" type="submit">Remove</button>
                                        </form>
                                    </div>
                                @elseif ($report->status === 'pending')
                                    <form method="POST" action="{{ route('admin.moderation.reports.update', $report) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="reviewed">
                                        <button class="theatre-action theatre-action--ghost" type="submit">Mark reviewed</button>
                                    </form>
                                @endif
                            </article>
                        @empty
                            <p class="admin-muted">
                                @if ($queue === 'resolved')
                                    No resolved reports yet.
                                @else
                                    No reports in this queue.
                                @endif
                            </p>
                        @endforelse
                    </div>
                    {{ $reports->links() }}
                </section>
            @endif
        </section>
    </main>
@endsection
