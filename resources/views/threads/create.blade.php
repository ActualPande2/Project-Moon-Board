@extends('layouts.discussion')

@section('title', 'Start a discussion — Project Moon Board')

@section('content')
    <main class="discussion-page discussion-page--form">
        <nav class="discussion-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">World tree</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('threads.index') }}">Discussions</a>
            <span aria-hidden="true">/</span>
            <span>pm/{{ $category->community_handle }}</span>
        </nav>

        <section class="discussion-form-card" aria-labelledby="thread-form-title">
            <p class="discussion-kicker">ADD YOUR VOICE</p>
            <h1 id="thread-form-title">Start a discussion</h1>
            <p class="discussion-form-card__intro">Your post will be added to pm/{{ $category->community_handle }}.</p>
            @include('threads.partials.form')
        </section>
    </main>
@endsection
