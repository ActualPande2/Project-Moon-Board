@extends('layouts.discussion')

@section('title', $user->name.' — Project Moon Board')

@section('content')
    <main class="discussion-page">
        <nav class="discussion-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">World tree</a>
            <span aria-hidden="true">/</span>
            <span>{{ $isOwnProfile ? 'Your profile' : 'u/'.$user->name }}</span>
        </nav>

        <div class="discussion-layout">
            <section class="discussion-feed" aria-labelledby="profile-title">
                <div class="discussion-feed__toolbar">
                    <div class="discussion-profile-heading">
                        <span class="discussion-profile-avatar" aria-hidden="true">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                        <div>
                            <p class="discussion-kicker">ARCHIVE MEMBER</p>
                            <h1 id="profile-title">{{ $isOwnProfile ? 'Your profile' : 'u/'.$user->name }}</h1>
                        </div>
                    </div>
                    @if ($isOwnProfile)
                        <button class="theatre-action" type="button" data-profile-dialog-open>Update details</button>
                    @endif
                </div>

                @php
                    $profileTabs = [
                        'overview' => 'Overview',
                        'posts' => 'Posts',
                        'comments' => 'Comments',
                    ];

                    if ($isOwnProfile) {
                        $profileTabs += [
                            'bookmarks' => 'Bookmarks',
                            'upvoted' => 'Upvoted',
                            'downvoted' => 'Downvoted',
                        ];
                    }
                @endphp

                <nav class="discussion-profile-tabs" aria-label="Profile activity">
                    @foreach ($profileTabs as $tabKey => $tabLabel)
                        @php
                            $tabUrl = $isOwnProfile
                                ? route('profile.show', ['tab' => $tabKey])
                                : route('users.show', ['user' => $user, 'tab' => $tabKey]);
                        @endphp
                        <a href="{{ $tabUrl }}" @class(['is-active' => $activeTab === $tabKey]) @if ($activeTab === $tabKey) aria-current="page" @endif>
                            {{ $tabLabel }}
                        </a>
                    @endforeach
                </nav>

                @if ($activeTab === 'overview')
                    @forelse ($overviewActivities as $activity)
                        @if ($activity['type'] === 'post')
                            <x-thread-card :thread="$activity['item']" :show-management="$isOwnProfile" />
                        @elseif ($activity['type'] === 'comment' || $activity['type'] === 'reply')
                            @include('users.partials.reply-activity', ['reply' => $activity['item']])
                        @else
                            <div class="discussion-profile-vote-activity">
                                <p>You {{ $activity['type'] === 'upvote' ? 'upvoted' : 'downvoted' }} this discussion</p>
                                <x-thread-card :thread="$activity['item']" />
                            </div>
                        @endif
                    @empty
                        <div class="discussion-empty-state"><h2>No activity yet.</h2></div>
                    @endforelse
                @elseif ($activeTab === 'comments')
                    <section class="discussion-profile-section" aria-labelledby="profile-comments-title">
                        <h2 id="profile-comments-title" class="visually-hidden">Comments</h2>
                        @forelse ($comments as $comment)
                            @include('users.partials.reply-activity', ['reply' => $comment])
                        @empty
                            <div class="discussion-empty-state"><h2>No comments yet.</h2></div>
                        @endforelse
                    </section>
                    @if ($comments->hasPages())
                        <div class="discussion-pagination">{{ $comments->links() }}</div>
                    @endif
                @else
                    @php
                        $emptyText = match ($activeTab) {
                            'posts' => 'No posts yet.',
                            'bookmarks' => 'No bookmarked posts yet.',
                            'upvoted' => 'No upvoted posts yet.',
                            'downvoted' => 'No downvoted posts yet.',
                            default => 'Nothing to show yet.',
                        };
                    @endphp

                    @forelse ($threads as $thread)
                        <x-thread-card :thread="$thread" :show-management="$activeTab === 'posts' && $isOwnProfile" />
                    @empty
                        <div class="discussion-empty-state"><h2>{{ $emptyText }}</h2></div>
                    @endforelse

                    @if ($threads->hasPages())
                        <div class="discussion-pagination">{{ $threads->links() }}</div>
                    @endif
                @endif
            </section>

            <aside class="discussion-sidebar">
                <section class="discussion-side-card">
                    <p class="discussion-kicker">MEMBER ACTIVITY</p>
                    <h2>u/{{ $user->name }}</h2>
                    <div class="discussion-side-card__stat">
                        <span aria-hidden="true">▤</span>
                        <span>{{ number_format($user->threads_count) }} {{ $user->threads_count === 1 ? 'post' : 'posts' }}</span>
                    </div>
                    <div class="discussion-side-card__stat">
                        <span aria-hidden="true">▤</span>
                        <span>{{ number_format($commentsCount) }} {{ $commentsCount === 1 ? 'comment' : 'comments' }}</span>
                    </div>
                    <div class="discussion-side-card__stat">
                        <span aria-hidden="true">↳</span>
                        <span>{{ number_format($nestedRepliesCount) }} {{ $nestedRepliesCount === 1 ? 'reply' : 'replies' }}</span>
                    </div>
                    @if ($isOwnProfile)
                        <div class="discussion-side-card__stat"><span aria-hidden="true">▣</span><span>{{ number_format($bookmarksCount) }} {{ $bookmarksCount === 1 ? 'bookmark' : 'bookmarks' }}</span></div>
                        <div class="discussion-side-card__stat"><span aria-hidden="true">▲</span><span>{{ number_format($upvotedCount) }} upvoted</span></div>
                        <div class="discussion-side-card__stat"><span aria-hidden="true">▼</span><span>{{ number_format($downvotedCount) }} downvoted</span></div>
                    @endif
                </section>
            </aside>
        </div>

        @if ($isOwnProfile)
            <dialog
                id="profile-settings-dialog"
                class="discussion-profile-dialog"
                data-profile-dialog
                aria-labelledby="profile-dialog-title"
                @if ($errors->any()) data-profile-open-on-load @endif
            >
                <header class="discussion-profile-dialog__header">
                    <div>
                        <p class="discussion-kicker">ACCOUNT SETTINGS</p>
                        <h2 id="profile-dialog-title">Update your details</h2>
                    </div>
                    <button class="discussion-profile-dialog__close" type="button" data-profile-dialog-close aria-label="Close profile settings">×</button>
                </header>

                <form action="{{ route('profile.update') }}" method="POST" class="discussion-profile-dialog__form">
                    @csrf
                    @method('PUT')

                    <label class="discussion-profile-dialog__field" for="profile-name">
                        Username
                        <input id="profile-name" class="theatre-input" type="text" name="name" value="{{ old('name', $user->name) }}" maxlength="255" autocomplete="username" required>
                        @error('name')
                            <span class="theatre-form-error">{{ $message }}</span>
                        @enderror
                    </label>

                    <label class="discussion-profile-dialog__field" for="profile-email">
                        Email
                        <input id="profile-email" class="theatre-input" type="email" name="email" value="{{ old('email', $user->email) }}" maxlength="255" autocomplete="email" required>
                        @error('email')
                            <span class="theatre-form-error">{{ $message }}</span>
                        @enderror
                    </label>

                    <p class="discussion-profile-dialog__hint">Leave both password fields blank to keep your current password.</p>

                    <div class="discussion-profile-dialog__field">
                        <label for="profile-password">New password</label>
                        <div class="discussion-profile-dialog__password">
                            <input id="profile-password" class="theatre-input" type="password" name="password" autocomplete="new-password">
                            <button class="discussion-profile-dialog__password-toggle" type="button" data-password-toggle aria-label="Show password" aria-controls="profile-password">
                                <svg data-eye-open viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                                <svg data-eye-closed viewBox="0 0 24 24" aria-hidden="true" hidden><path d="M3 3l18 18M10.6 6.2A11.8 11.8 0 0 1 12 6c6.5 0 10 6 10 6a16 16 0 0 1-3.1 3.8M6.2 6.8C3.5 8.5 2 12 2 12s3.5 6 10 6c1.4 0 2.6-.3 3.7-.8"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
                            </button>
                        </div>
                        @error('password')
                            <span class="theatre-form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="discussion-profile-dialog__field">
                        <label for="profile-password-confirmation">Confirm new password</label>
                        <div class="discussion-profile-dialog__password">
                            <input id="profile-password-confirmation" class="theatre-input" type="password" name="password_confirmation" autocomplete="new-password">
                            <button class="discussion-profile-dialog__password-toggle" type="button" data-password-toggle aria-label="Show password" aria-controls="profile-password-confirmation">
                                <svg data-eye-open viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                                <svg data-eye-closed viewBox="0 0 24 24" aria-hidden="true" hidden><path d="M3 3l18 18M10.6 6.2A11.8 11.8 0 0 1 12 6c6.5 0 10 6 10 6a16 16 0 0 1-3.1 3.8M6.2 6.8C3.5 8.5 2 12 2 12s3.5 6 10 6c1.4 0 2.6-.3 3.7-.8"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
                            </button>
                        </div>
                    </div>

                    <footer class="discussion-profile-dialog__actions">
                        <button class="theatre-action theatre-action--ghost" type="button" data-profile-dialog-close>Cancel</button>
                        <button class="theatre-action" type="submit">Save changes</button>
                    </footer>
                </form>
            </dialog>
        @endif

    </main>
@endsection
