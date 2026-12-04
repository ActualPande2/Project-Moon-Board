<nav class="admin-tabs" aria-label="Admin sections">
    <a href="{{ route('admin.dashboard') }}" @class(['is-active' => $active === 'overview']) @if ($active === 'overview') aria-current="page" @endif>Overview</a>
    <a href="{{ route('admin.moderation.index') }}" @class(['is-active' => $active === 'moderation']) @if ($active === 'moderation') aria-current="page" @endif>Content Moderation</a>
    @can('manage-lookups')
        <a href="{{ route('admin.users.index') }}" @class(['is-active' => $active === 'users']) @if ($active === 'users') aria-current="page" @endif>User Management</a>
        <a href="{{ route('admin.tags.index') }}" @class(['is-active' => $active === 'tags']) @if ($active === 'tags') aria-current="page" @endif>Tag Management</a>
        <a href="{{ route('admin.lookups.index') }}" @class(['is-active' => $active === 'communities']) @if ($active === 'communities') aria-current="page" @endif>Community Settings</a>
    @endcan
</nav>
