@extends('layouts.discussion')

@section('title', 'Edit discussion — Project Moon Board')

@section('content')
    <main class="discussion-page discussion-page--form">
        <nav class="discussion-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">World tree</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('categories.show', $thread->category) }}">pm/{{ $thread->category->community_handle }}</a>
            <span aria-hidden="true">/</span>
            <span>Edit post</span>
        </nav>

        <section class="discussion-form-card" aria-labelledby="thread-form-title">
            <p class="discussion-kicker">REVISE YOUR POST</p>
            <h1 id="thread-form-title">Edit discussion</h1>
            @include('threads.partials.form', ['thread' => $thread])
        </section>
    </main>
@endsection
