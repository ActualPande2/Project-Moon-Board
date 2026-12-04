@extends('layouts.discussion')

@section('title', 'Tags — Project Moon Board')

@section('content')
    <main class="discussion-page">
        <nav class="discussion-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">World tree</a>
            <span aria-hidden="true">/</span>
            <span>Tags</span>
        </nav>

        <section class="discussion-directory" aria-labelledby="tags-title">
            <div class="discussion-feed__toolbar">
                <div>
                    <p class="discussion-kicker">SORT THE ARCHIVE</p>
                    <h1 id="tags-title">Browse by tag</h1>
                </div>
            </div>

            <div class="discussion-directory__grid">
                @forelse ($tags as $tag)
                    <a class="discussion-directory-card" href="{{ route('tags.show', $tag) }}">
                        <span class="discussion-tag">{{ $tag->name }}</span>
                        <span class="discussion-directory-card__copy">
                            <strong>{{ $tag->threads_count }} {{ $tag->threads_count === 1 ? 'discussion' : 'discussions' }}</strong>
                            <span>Open posts marked {{ $tag->name }}.</span>
                        </span>
                    </a>
                @empty
                    <div class="discussion-empty-state">
                        <h2>No tags are available.</h2>
                    </div>
                @endforelse
            </div>
        </section>
    </main>
@endsection
