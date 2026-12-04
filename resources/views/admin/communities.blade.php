@extends('layouts.discussion')

@section('title', 'Community settings — Project Moon Board')

@section('content')
    <main class="discussion-page admin-page">
        @include('admin.partials.navigation', ['active' => 'communities'])

        <section class="discussion-directory admin-panel" aria-labelledby="admin-communities-title">
            <p class="discussion-kicker">ADMINISTRATION</p>
            <h1 id="admin-communities-title">Game community settings</h1>
            <p class="admin-muted">Edit the existing community names and descriptions.</p>

            @if ($errors->any())
                <div class="admin-lookups__errors" role="alert">@foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>
            @endif

            <div class="admin-lookup-list">
                @foreach ($categories as $category)
                    <article class="admin-lookup-item">
                        <p class="discussion-kicker">{{ $category->threads_count }} {{ $category->threads_count === 1 ? 'post' : 'posts' }}</p>
                        <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="admin-lookup-edit-form">
                            @csrf
                            @method('PUT')
                            <label class="theatre-form-field"><span>Name</span><input class="theatre-input" type="text" name="name" value="{{ $category->name }}" maxlength="255" required></label>
                            <label class="theatre-form-field"><span>Description</span><textarea class="theatre-input" name="description" rows="3" maxlength="2000">{{ $category->description }}</textarea></label>
                            <button class="theatre-action" type="submit">Save community</button>
                        </form>
                    </article>
                @endforeach
            </div>
        </section>
    </main>
@endsection
