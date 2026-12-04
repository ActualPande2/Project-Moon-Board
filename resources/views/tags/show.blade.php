@extends('layouts.discussion')

@section('title', $tag->name.' — Project Moon Board')

@section('content')
    <main class="discussion-page">
        <nav class="discussion-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">World tree</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('tags.index') }}">Tags</a>
            <span aria-hidden="true">/</span>
            <span>{{ $tag->name }}</span>
        </nav>

        <div class="discussion-layout">
            <section class="discussion-feed" aria-labelledby="tag-feed-title">
                <div class="discussion-feed__toolbar">
                    <div>
                        <p class="discussion-kicker">DISCUSSIONS MARKED</p>
                        <h1 id="tag-feed-title">{{ $tag->name }}</h1>
                    </div>
                    <a class="theatre-nav-link" href="{{ route('tags.index') }}">All tags</a>
                </div>

                <p class="visually-hidden" data-vote-status role="status" aria-live="polite"></p>

                @forelse ($threads as $thread)
                    <x-thread-card :thread="$thread" />
                @empty
                    <div class="discussion-empty-state">
                        <h2>No posts use this tag yet.</h2>
                        <p>Discussions marked {{ $tag->name }} will appear here.</p>
                    </div>
                @endforelse

                @if ($threads->hasPages())
                    <div class="discussion-pagination">{{ $threads->links() }}</div>
                @endif
            </section>

            <aside class="discussion-sidebar">
                <section class="discussion-side-card">
                    <p class="discussion-kicker">TAG ARCHIVE</p>
                    <h2>{{ $tag->name }}</h2>
                    <p>Browse conversations across the Project Moon communities with this tag.</p>
                    <div class="discussion-side-card__stat">
                        <span aria-hidden="true">▤</span>
                        <span>{{ number_format($threads->total()) }} {{ $threads->total() === 1 ? 'post' : 'posts' }}</span>
                    </div>
                </section>
            </aside>
        </div>
    </main>
@endsection
