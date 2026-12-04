@extends('layouts.discussion')

@section('title', 'Discussions — Project Moon Board')

@section('transition')
    <x-lobcorp-transition />
@endsection

@section('content')
    <main class="discussion-page">
        <nav class="discussion-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">World tree</a>
            <span aria-hidden="true">/</span>
            <span>All discussions</span>
        </nav>

        <div class="discussion-layout">
            <section class="discussion-feed" aria-labelledby="all-discussions-title">
                <div class="discussion-feed__toolbar">
                    <div>
                        <p class="discussion-kicker">THE DISCUSSION THEATRE</p>
                        <h1 id="all-discussions-title">All discussions</h1>
                    </div>
                    @auth
                        <a class="theatre-action" href="{{ route('home') }}">Choose a community</a>
                    @else
                        <a class="theatre-action" href="{{ route('login') }}">Sign in to post</a>
                    @endauth
                </div>

                <p class="visually-hidden" data-vote-status role="status" aria-live="polite"></p>

                @forelse ($threads as $thread)
                    <x-thread-card :thread="$thread" :community-link="true" />
                @empty
                    <div class="discussion-empty-state">
                        <span class="discussion-empty-state__icon" aria-hidden="true">✦</span>
                        <p class="discussion-kicker">A QUIET CORNER OF THE CITY</p>
                        <h2>No discussions yet.</h2>
                        <p>Choose a community and start the first conversation.</p>
                    </div>
                @endforelse

                @if ($threads->hasPages())
                    <div class="discussion-pagination">{{ $threads->links() }}</div>
                @endif
            </section>

            <aside class="discussion-sidebar" aria-label="Browse communities and tags">
                <section class="discussion-side-card">
                    <p class="discussion-kicker">COMMUNITIES</p>
                    <ul class="discussion-community-list">
                        @foreach ($categories as $category)
                            <li>
                                <a
                                    href="{{ route('categories.show', $category) }}"
                                    @if ($category->name === 'Lobotomy Corporation') data-lobcorp-link @endif
                                >
                                    <span class="discussion-community-list__seal" aria-hidden="true">{{ strtoupper(substr($category->name, 0, 1)) }}</span>
                                    <span>pm/{{ $category->community_handle }}</span>
                                    <span class="discussion-list-count">{{ $category->threads_count }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </section>

                <section class="discussion-side-card">
                    <p class="discussion-kicker">POPULAR TAGS</p>
                    <div class="discussion-post__tags">
                        @foreach ($tags as $tag)
                            <a class="discussion-tag" href="{{ route('tags.show', $tag) }}">{{ $tag->name }}</a>
                        @endforeach
                    </div>
                </section>
            </aside>
        </div>
    </main>
@endsection
