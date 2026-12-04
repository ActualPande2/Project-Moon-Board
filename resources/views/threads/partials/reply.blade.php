@php
    $children = $replyGroups->get($reply->getKey(), collect());
    $authorName = $reply->user?->name ?? 'Unknown member';
    $reportLabel = $reply->parent_id === null ? 'comment' : 'reply';
@endphp

<article
    class="discussion-comment{{ $reply->trashed() ? ' discussion-comment--deleted' : '' }}"
    @unless ($reply->trashed()) data-comment-owner @endunless
>
    @if ($reply->trashed())
        <span class="discussion-comment__vote-placeholder" aria-hidden="true"></span>
    @else
        <x-reply-vote :reply="$reply" />
    @endif

    <div class="discussion-comment__body">
        <header class="discussion-comment__meta">
            <span class="discussion-comment__avatar" aria-hidden="true">{{ strtoupper(substr($authorName, 0, 1)) }}</span>
            @if ($reply->user)
                <a class="discussion-comment__author" href="{{ route('users.show', $reply->user) }}">u/{{ $authorName }}</a>
            @else
                <span class="discussion-comment__author">u/{{ $authorName }}</span>
            @endif
            <span aria-hidden="true">·</span>
            <time datetime="{{ $reply->created_at->toIso8601String() }}">{{ $reply->created_at->diffForHumans() }}</time>
        </header>

        @if ($reply->trashed())
            <p class="discussion-comment__deleted-copy">[Deleted Comment]</p>
        @else
            <p class="discussion-comment__copy">{{ $reply->content }}</p>

            <div class="discussion-comment__tools">
                @auth
                    <button class="theatre-reply-action" type="button" data-comment-form-open="reply">
                        Reply
                    </button>

                    <details class="discussion-comment-menu">
                        <summary aria-label="{{ ucfirst($reportLabel) }} actions"><span aria-hidden="true">⋯</span></summary>
                        <div class="discussion-comment-menu__panel">
                            @can('manage-reply', $reply)
                                <button type="button" data-comment-form-open="edit">Edit</button>
                            @endcan
                            @can('delete-reply', $reply)
                                <form method="POST" action="{{ route('threads.replies.destroy', [$thread, $reply]) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit">Delete</button>
                                </form>
                            @endcan
                            <x-report-action reportable-type="reply" :reportable-id="$reply->getKey()" :label="$reportLabel" />
                        </div>
                    </details>
                @endauth
                @guest
                    <a class="theatre-reply-action" href="{{ route('login') }}">Log in to reply</a>
                @endguest
            </div>

            @auth
                <form
                    method="POST"
                    action="{{ route('threads.replies.store', $thread) }}"
                    class="discussion-comment-form discussion-comment-form--inline"
                    data-comment-form="reply"
                    @if ((string) old('parent_id') !== (string) $reply->getKey()) hidden @endif
                >
                    @csrf
                    <input type="hidden" name="parent_id" value="{{ $reply->getKey() }}">
                    <label class="visually-hidden" for="reply-content-{{ $reply->getKey() }}">Reply to u/{{ $authorName }}</label>
                    <div class="discussion-comment-form__editor">
                        <textarea
                            id="reply-content-{{ $reply->getKey() }}"
                            name="content"
                            rows="3"
                            required
                            placeholder="Reply to u/{{ $authorName }}"
                            data-original-content=""
                        >{{ (string) old('parent_id') === (string) $reply->getKey() ? old('content') : '' }}</textarea>
                        @if ((string) old('parent_id') === (string) $reply->getKey())
                            @error('content')
                                <p class="discussion-form-error">{{ $message }}</p>
                            @enderror
                        @endif
                        <div class="discussion-comment-form__actions">
                            <button class="discussion-button discussion-button--secondary" type="button" data-comment-form-cancel>Cancel</button>
                            <button type="submit" class="discussion-button">Reply</button>
                        </div>
                    </div>
                </form>

                @can('manage-reply', $reply)
                    <form
                        method="POST"
                        action="{{ route('threads.replies.update', [$thread, $reply]) }}"
                        class="discussion-comment-form discussion-comment-form--inline"
                        data-comment-form="edit"
                        @if ((string) old('reply_id') !== (string) $reply->getKey()) hidden @endif
                    >
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="reply_id" value="{{ $reply->getKey() }}">
                        <label for="edit-reply-content-{{ $reply->getKey() }}">Edit your comment</label>
                        <div class="discussion-comment-form__editor">
                            <textarea
                                id="edit-reply-content-{{ $reply->getKey() }}"
                                name="content"
                                rows="3"
                                required
                                data-original-content="{{ $reply->content }}"
                            >{{ (string) old('reply_id') === (string) $reply->getKey() ? old('content', $reply->content) : $reply->content }}</textarea>
                            @if ((string) old('reply_id') === (string) $reply->getKey())
                                @error('content')
                                    <p class="discussion-form-error">{{ $message }}</p>
                                @enderror
                            @endif
                            <div class="discussion-comment-form__actions">
                                <button class="discussion-button discussion-button--secondary" type="button" data-comment-form-cancel>Cancel</button>
                                <button type="submit" class="discussion-button">Save</button>
                            </div>
                        </div>
                    </form>
                @endcan
            @endauth
        @endif

        @if ($children->isNotEmpty())
            <div class="discussion-comment__children" data-comment-children>
                <svg class="discussion-comment__connector" aria-hidden="true" data-comment-connector>
                    <path class="discussion-comment__connector-path" data-comment-connector-path></path>
                </svg>
                @foreach ($children as $child)
                    @include('threads.partials.reply', ['reply' => $child, 'replyGroups' => $replyGroups])
                @endforeach
            </div>
        @endif
    </div>
</article>
