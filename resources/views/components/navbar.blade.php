@props(['showDiscussions' => false])

<header class="theatre-header">
    <div class="theatre-header__inner">
        <a href="{{ route('home') }}" class="theatre-brand" aria-label="Project Moon Board home">
            <span class="theatre-brand__seal" aria-hidden="true">PM</span>
            <span>
                <span class="theatre-brand__title">Project Moon Board</span>
                <span class="theatre-brand__subtitle">The discussion theatre</span>
            </span>
        </a>

        <nav class="theatre-navigation" aria-label="Account navigation">
            @if ($showDiscussions)
                <a href="{{ route('threads.index') }}" class="theatre-action theatre-action--ghost">
                    All Discussions
                </a>
            @endif

            @auth
                <a href="{{ route('profile.show') }}" class="theatre-nav-link">
                    u/{{ auth()->user()->name }}
                </a>
                @can('manage-moderation')
                    <a href="{{ route('admin.dashboard') }}" class="theatre-nav-link">Admin</a>
                @endcan
                <form action="{{ route('logout') }}" method="POST" class="theatre-logout-form">
                    @csrf
                    <button type="submit" class="theatre-button-link">
                        Log out
                    </button>
                </form>
            @endauth

            @guest
                <a href="{{ route('login') }}" class="theatre-nav-link" data-auth-switch="login">Log in</a>
                <a href="{{ route('register') }}" class="theatre-action theatre-action--ghost" data-auth-switch="register">
                    Register
                </a>
            @endguest
        </nav>
    </div>
</header>
