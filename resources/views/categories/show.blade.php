@extends('layouts.discussion')

@php
    $communityHandle = $category->community_handle;
    $communityIcon = match ($category->name) {
        'Limbus Company' => asset('images/icons/limbus-company.png'),
        'Library of Ruina' => asset('images/icons/library-of-ruina.webp'),
        'Lobotomy Corporation' => asset('images/icons/lobotomy-corporation.png'),
        default => null,
    };
    $communityCover = match ($category->name) {
        'Limbus Company' => asset('images/Limbus.png'),
        'Library of Ruina' => asset('images/Ruina.jpg'),
        'Lobotomy Corporation' => asset('images/LobCorp.png'),
        default => null,
    };
    $communityDescription = $category->description ?: 'A place to share discussions, questions, theories, and discoveries about '.$category->name.'.';
@endphp

@section('title', 'pm/'.$communityHandle.' — Project Moon Board')
@section('meta_description')
    <meta name="description" content="{{ $communityDescription }}">
@endsection
@if ($category->name === 'Lobotomy Corporation' && request()->query('arrival') === 'lobotomy')
    @section('html_attributes', 'data-lobcorp-arrival="true"')
@endif
@section('transition')
    @if ($category->name === 'Lobotomy Corporation' && request()->query('arrival') === 'lobotomy')
        <x-lobcorp-transition :arrival="true" />
    @else
        <x-lobcorp-transition />
    @endif
@endsection

@section('content')
    <main class="discussion-page">
            <nav class="discussion-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">World tree</a>
                <span aria-hidden="true">/</span>
                <span>pm/{{ $communityHandle }}</span>
            </nav>

            <section class="discussion-community" aria-labelledby="community-title">
                <div
                    class="discussion-community__cover"
                    @if ($communityCover)
                        style="--community-cover: url('{{ $communityCover }}')"
                    @endif
                    aria-hidden="true"
                ></div>

                <div class="discussion-community__identity">
                    @if ($communityIcon)
                        <img class="discussion-community__icon" src="{{ $communityIcon }}" alt="">
                    @else
                        <span class="discussion-community__icon discussion-community__icon--fallback" aria-hidden="true">PM</span>
                    @endif

                    <div class="discussion-community__copy">
                        <p class="discussion-kicker">PROJECT MOON COMMUNITY</p>
                        <h1 id="community-title">pm/{{ $communityHandle }}</h1>
                        <p>{{ $communityDescription }}</p>
                    </div>

                    <div class="discussion-community__count">
                        <span>Posts</span>
                        <strong>{{ number_format($threads->total()) }}</strong>
                        <span>Comments</span>
                        <strong>{{ number_format($category->replies_count) }}</strong>
                    </div>
                </div>
            </section>

            <div class="discussion-layout">
                <section class="discussion-feed" aria-labelledby="discussion-feed-title">
                    <div class="discussion-feed__toolbar">
                        <div>
                            <p class="discussion-kicker">COMMUNITY FEED</p>
                            <h2 id="discussion-feed-title">Posts</h2>
                        </div>
                        <div class="discussion-toolbar-actions">
                            @auth
                                <a class="theatre-action" href="{{ route('categories.threads.create', $category) }}">Start a discussion</a>
                            @else
                                <a class="theatre-action" href="{{ route('login') }}">Sign in to post</a>
                            @endauth
                            <span class="discussion-sort-label"><span aria-hidden="true">↓</span> Newest</span>
                        </div>
                    </div>

                    <p class="visually-hidden" data-vote-status role="status" aria-live="polite"></p>

                    @forelse ($threads as $thread)
                        <x-thread-card :thread="$thread" :community-handle="$communityHandle" />
                    @empty
                        <div class="discussion-empty-state">
                            <span class="discussion-empty-state__icon" aria-hidden="true">✦</span>
                            <p class="discussion-kicker">A QUIET CORNER OF THE CITY</p>
                            <h2>No posts here yet.</h2>
                            <p>When a discussion starts in pm/{{ $communityHandle }}, it will appear here.</p>
                        </div>
                    @endforelse

                    @if ($threads->hasPages())
                        <div class="discussion-pagination">
                            {{ $threads->links() }}
                        </div>
                    @endif
                </section>

                <aside class="discussion-sidebar" aria-label="Community information">
                    <section class="discussion-side-card">
                        <p class="discussion-kicker">ABOUT COMMUNITY</p>
                        <h2>pm/{{ $communityHandle }}</h2>
                        <p>{{ $communityDescription }}</p>
                        <div class="discussion-side-card__stat">
                            <span aria-hidden="true">▤</span>
                            <span>{{ number_format($threads->total()) }} {{ $threads->total() === 1 ? 'post' : 'posts' }}</span>
                        </div>
                        <div class="discussion-side-card__stat">
                            <span aria-hidden="true">↳</span>
                            <span>{{ number_format($category->replies_count) }} {{ $category->replies_count === 1 ? 'comment' : 'comments' }}</span>
                        </div>
                    </section>

                    @if ($otherCommunities->isNotEmpty())
                        <section class="discussion-side-card">
                            <p class="discussion-kicker">OTHER COMMUNITIES</p>
                            <ul class="discussion-community-list">
                                @foreach ($otherCommunities as $otherCommunity)
                                    <li>
                                        <a
                                            href="{{ route('categories.show', $otherCommunity) }}"
                                            @if ($otherCommunity->name === 'Lobotomy Corporation') data-lobcorp-link @endif
                                        >
                                            <span class="discussion-community-list__seal" aria-hidden="true">{{ strtoupper(substr($otherCommunity->name, 0, 1)) }}</span>
                                            <span>pm/{{ $otherCommunity->community_handle }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </section>
                    @endif

                    <p class="discussion-sidebar__note">A community for thoughtful discussion and shared discoveries.</p>
                </aside>
            </div>
        </main>
@endsection
