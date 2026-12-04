@extends('layouts.discussion')

@section('title', 'User management — Project Moon Board')

@section('content')
    <main class="discussion-page admin-page">
        @include('admin.partials.navigation', ['active' => 'users'])

        <section class="discussion-directory admin-panel" aria-labelledby="admin-users-title">
            <p class="discussion-kicker">ADMINISTRATION</p>
            <h1 id="admin-users-title">User management</h1>

            <form method="GET" action="{{ route('admin.users.index') }}" class="admin-search-form">
                <label for="user-search">Search registered users</label>
                <div><input class="theatre-input" id="user-search" name="search" type="search" value="{{ $search }}" placeholder="Name or email"><button class="theatre-action" type="submit">Search</button></div>
            </form>

            <div class="admin-user-list">
                @forelse ($users as $user)
                    <article class="admin-user-row">
                        <div class="admin-user-row__identity">
                            <strong>{{ $user->name }}</strong>
                            <span>{{ $user->email }}</span>
                        </div>
                        <span class="admin-role-badge admin-role-badge--{{ $user->role }}">{{ ucfirst($user->role) }}</span>
                        @if ($user->isAdmin())
                            <span class="admin-protected">Protected administrator</span>
                        @else
                            <form method="POST" action="{{ route('admin.users.role.update', $user) }}" class="admin-role-form">
                                @csrf
                                @method('PATCH')
                                <label class="visually-hidden" for="role-{{ $user->id }}">Role for {{ $user->name }}</label>
                                <select class="theatre-input" id="role-{{ $user->id }}" name="role">
                                    <option value="user" @selected($user->role === 'user')>User</option>
                                    <option value="moderator" @selected($user->role === 'moderator')>Moderator</option>
                                </select>
                                <button class="theatre-action" type="submit">Save role</button>
                            </form>
                        @endif
                    </article>
                @empty
                    <p class="admin-muted">No users match this search.</p>
                @endforelse
            </div>
            {{ $users->links() }}
        </section>
    </main>
@endsection
