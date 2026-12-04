@extends('layouts.discussion')

@php
    $communityHandle = $thread->category->community_handle;
    $communityDescription = $thread->category->description ?: 'A place to share discussions, questions, theories, and discoveries about '.$thread->category->name.'.';
@endphp

@section('title', $thread->title.' — pm/'.$communityHandle)

@section('content')
    <main class="discussion-page discussion-page--thread">
            <nav class="discussion-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">World tree</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('categories.show', $thread->category) }}">pm/{{ $communityHandle }}</a>
                <span aria-hidden="true">/</span>
                <span>Post</span>
            </nav>

            <div class="discussion-layout">
                <div class="discussion-thread-main">
                    <article class="discussion-post discussion-post--detail">
                        <x-thread-vote :thread="$thread" />

                        @auth
                            <details class="discussion-overflow-menu discussion-overflow-menu--post">
                                <summary aria-label="Discussion actions">
                                    <span aria-hidden="true">⋯</span>
                                </summary>
                                <div class="discussion-overflow-menu__panel">
                                    @can('manage-thread', $thread)
                                        <a href="{{ route('threads.edit', $thread) }}">Edit discussion</a>
                                    @endcan
                                    @can('delete-thread', $thread)
                                        <form method="POST" action="{{ route('threads.destroy', $thread) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit">Delete discussion</button>
                                        </form>
                                    @endcan
                                    @if ((int) auth()->id() !== (int) $thread->user_id)
                                        <x-report-action reportable-type="thread" :reportable-id="$thread->getKey()" label="post" />
                                    @endif
                                </div>
                            </details>
                        @endauth

                        <div class="discussion-post__body">
                            <div class="discussion-post__meta">
                                <span class="discussion-post__avatar" aria-hidden="true">{{ strtoupper(substr($thread->user->name, 0, 1)) }}</span>
                                <a class="discussion-post__author" href="{{ route('users.show', $thread->user) }}">u/{{ $thread->user->name }}</a>
                                <span aria-hidden="true">·</span>
                                <time datetime="{{ $thread->created_at->toIso8601String() }}">{{ $thread->created_at->diffForHumans() }}</time>
                            </div>

                            <h1 class="discussion-post__title discussion-post__title--detail">{{ $thread->title }}</h1>

                            @if ($thread->tags->isNotEmpty() || $thread->is_spoiler)
                                <div class="discussion-post__tags" aria-label="Post tags">
                                    @foreach ($thread->tags as $tag)
                                        <span class="discussion-tag{{ $tag->pivot->is_primary ? ' discussion-tag--primary' : '' }}">{{ $tag->name }}</span>
                                    @endforeach
                                    @if ($thread->is_spoiler)
                                        <span class="discussion-spoiler-badge">Spoiler</span>
                                    @endif
                                </div>
                            @endif

                            @if ($thread->is_spoiler)
                                <details class="discussion-spoiler discussion-spoiler--detail">
                                    <summary>Reveal spoiler</summary>
                                    <div class="discussion-thread-content">{{ $thread->content }}</div>
                                </details>
                            @else
                                <div class="discussion-thread-content">{{ $thread->content }}</div>
                            @endif

                            <a class="discussion-post__comments-link" href="#comments">
                                <span aria-hidden="true">▤</span>
                                {{ $replyCount }} {{ $replyCount === 1 ? 'comment' : 'comments' }}
                            </a>
                            <x-thread-bookmark :thread="$thread" />

                        </div>
                    </article>

                    <section class="discussion-comments" id="comments" aria-labelledby="comments-title">
                        <div class="discussion-comments__heading">
                            <div>
                                <p class="discussion-kicker">THE CONVERSATION</p>
                                <h2 id="comments-title">{{ $replyCount }} {{ $replyCount === 1 ? 'Comment' : 'Comments' }}</h2>
                            </div>
                            <a href="{{ route('categories.show', $thread->category) }}">Back to pm/{{ $communityHandle }}</a>
                        </div>

                        @auth
                            <div class="discussion-comment-composer" data-comment-composer>
                                <button
                                    class="discussion-comment-composer__trigger"
                                    type="button"
                                    data-comment-form-open="new"
                                    @if ($errors->has('content') && !old('parent_id') && !old('reply_id')) hidden @endif
                                >
                                    Join the conversation
                                </button>
                                <form
                                    method="POST"
                                    action="{{ route('threads.replies.store', $thread) }}"
                                    class="discussion-comment-form"
                                    data-comment-form="new"
                                    @if (!$errors->has('content') || old('parent_id') || old('reply_id')) hidden @endif
                                >
                                    @csrf
                                    <label class="visually-hidden" for="discussion-reply-content">Add to the discussion</label>
                                    <div class="discussion-comment-form__editor">
                                        <textarea id="discussion-reply-content" name="content" rows="4" required placeholder="Join the conversation">{{ !old('parent_id') && !old('reply_id') ? old('content') : '' }}</textarea>
                                        @if ($errors->has('content') && !old('parent_id') && !old('reply_id'))
                                            @error('content')
                                                <p class="discussion-form-error">{{ $message }}</p>
                                            @enderror
                                        @endif
                                        <div class="discussion-comment-form__actions">
                                            <button class="discussion-button discussion-button--secondary" type="button" data-comment-form-cancel>Cancel</button>
                                            <button type="submit" class="discussion-button">Comment</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        @else
                            <div class="discussion-login-prompt">
                                <p>Join the conversation.</p>
                                <a href="{{ route('login') }}">Log in</a>
                                <span>or</span>
                                <a href="{{ route('register') }}">create an account</a>
                                <span>to leave a comment.</span>
                            </div>
                        @endauth

                        <div class="discussion-comment-list">
                            @forelse ($rootReplies as $reply)
                                @include('threads.partials.reply', ['reply' => $reply, 'replyGroups' => $replyGroups])
                            @empty
                                <div class="discussion-empty-state discussion-empty-state--comments">
                                    <h3>No comments yet.</h3>
                                    <p>Be the first to add something to the conversation.</p>
                                </div>
                            @endforelse
                        </div>
                    </section>
                </div>

                <aside class="discussion-sidebar" aria-label="Community information">
                    <section class="discussion-side-card">
                        <p class="discussion-kicker">ABOUT COMMUNITY</p>
                        <h2>pm/{{ $communityHandle }}</h2>
                        <p>{{ $communityDescription }}</p>
                        <a class="discussion-side-card__link" href="{{ route('categories.show', $thread->category) }}">Visit community</a>
                    </section>
                </aside>
            </div>
        </main>
@endsection
