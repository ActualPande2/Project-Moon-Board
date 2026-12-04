<?php

use App\Models\Category;
use App\Models\Reply;
use App\Models\Tag;
use App\Models\Thread;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

test('guests can open the discussion list and a detail page without edit controls', function () {
    $thread = Thread::factory()->create(['title' => 'Public archive thread']);

    $this->get(route('threads.index'))
        ->assertOk()
        ->assertSee('Public archive thread')
        ->assertDontSee('Edit discussion')
        ->assertDontSee('Delete discussion');

    $this->get(route('threads.show', $thread))
        ->assertOk()
        ->assertSee('Public archive thread')
        ->assertDontSee('Edit discussion')
        ->assertDontSee('Delete discussion');
});

test('guests who open a discussion create URL are sent to the login flow', function () {
    $category = Category::factory()->create();

    $this->get(route('categories.threads.create', $category))
        ->assertRedirect(route('login'));

    $this->get(route('login'))
        ->assertRedirect(route('home', ['auth' => 'login']));
});

test('registration logs the new user in and shows their name in navigation', function () {
    $this->post(route('register.store'), [
        'name' => 'Mira Vale',
        'email' => 'mira@example.test',
        'password' => 'MoonBoard123!',
        'password_confirmation' => 'MoonBoard123!',
    ])->assertRedirect(route('home'));

    $this->assertAuthenticated();
    $this->assertDatabaseHas('users', [
        'email' => 'mira@example.test',
        'role' => 'user',
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('u/Mira Vale');
});

test('failed login reports an error and preserves the email input', function () {
    User::factory()->create(['email' => 'wrong-password@example.test']);

    $this->followingRedirects()
        ->from(route('home', ['auth' => 'login']))
        ->post(route('login.store'), [
            'email' => 'wrong-password@example.test',
            'password' => 'not-the-password',
        ])
        ->assertOk()
        ->assertSee('wrong-password@example.test')
        ->assertSee('These credentials do not match our records.');
});

test('owners can edit their discussion and receive a success message', function () {
    $thread = Thread::factory()->create(['title' => 'Before edit']);

    $this->actingAs($thread->user)
        ->put(route('threads.update', $thread), [
            'title' => 'After edit',
            'content' => 'The archive entry has been updated.',
        ])
        ->assertRedirect(route('threads.show', $thread))
        ->assertSessionHas('status', 'Thread updated.');

    $this->assertDatabaseHas('threads', [
        'id' => $thread->getKey(),
        'title' => 'After edit',
    ]);
});

test('a user cannot open another users discussion edit URL', function () {
    $thread = Thread::factory()->create();
    $otherUser = User::factory()->create();

    $this->actingAs($otherUser)
        ->get(route('threads.edit', $thread))
        ->assertForbidden();
});

test('non-admin users cannot open the lookup manager', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('admin.lookups.index'))
        ->assertForbidden();
});

test('admins can edit another users discussion', function () {
    $thread = Thread::factory()->create(['title' => 'Owner post']);
    $admin = User::factory()->create();
    $admin->role = 'admin';
    $admin->save();

    $this->actingAs($admin)
        ->put(route('threads.update', $thread), [
            'title' => 'Admin edit',
            'content' => 'Updated by an administrator.',
        ])
        ->assertRedirect(route('threads.show', $thread))
        ->assertSessionHas('status', 'Thread updated.');

    $this->assertDatabaseHas('threads', [
        'id' => $thread->getKey(),
        'title' => 'Admin edit',
    ]);
});

test('tag pivots can be attached changed and removed with their pivot value', function () {
    $thread = Thread::factory()->create();
    $firstTag = Tag::factory()->create();
    $secondTag = Tag::factory()->create();
    $owner = $thread->user;

    $this->actingAs($owner)->put(route('threads.update', $thread), [
        'title' => $thread->title,
        'content' => $thread->content,
        'tag_id' => $firstTag->getKey(),
    ])->assertSessionHas('status', 'Thread updated.');

    $this->assertDatabaseHas('thread_tag', [
        'thread_id' => $thread->getKey(),
        'tag_id' => $firstTag->getKey(),
        'is_primary' => true,
    ]);

    $this->put(route('threads.update', $thread), [
        'title' => $thread->title,
        'content' => $thread->content,
        'tag_id' => $secondTag->getKey(),
    ]);

    $this->assertDatabaseMissing('thread_tag', [
        'thread_id' => $thread->getKey(),
        'tag_id' => $firstTag->getKey(),
    ]);
    $this->assertDatabaseHas('thread_tag', [
        'thread_id' => $thread->getKey(),
        'tag_id' => $secondTag->getKey(),
        'is_primary' => true,
    ]);

    $this->put(route('threads.update', $thread), [
        'title' => $thread->title,
        'content' => $thread->content,
        'tag_id' => null,
    ]);

    $this->assertDatabaseMissing('thread_tag', ['thread_id' => $thread->getKey()]);
});

test('the community page displays replies through its discussions', function () {
    $category = Category::factory()->create();
    $thread = Thread::factory()->create(['category_id' => $category->getKey()]);
    Reply::factory()->create(['thread_id' => $thread->getKey()]);

    $this->get(route('categories.show', $category))
        ->assertOk()
        ->assertSee('1 comment');
});

test('invalid discussion input shows errors keeps old input and saves nothing', function () {
    $category = Category::factory()->create();
    $threadTitle = str_repeat('x', 151);

    $this->actingAs(User::factory()->create())
        ->from(route('categories.threads.create', $category))
        ->post(route('categories.threads.store', $category), [
            'title' => $threadTitle,
            'content' => 'This should not be saved.',
        ])
        ->assertRedirect(route('categories.threads.create', $category))
        ->assertSessionHasErrors('title')
        ->assertSessionHas('_old_input.title', $threadTitle);

    $this->assertDatabaseMissing('threads', ['content' => 'This should not be saved.']);
});

test('the discussion list uses a steady query count for ten and one hundred rows', function () {
    $category = Category::factory()->create();
    $user = User::factory()->create();
    Thread::factory()->count(10)->create([
        'category_id' => $category->getKey(),
        'user_id' => $user->getKey(),
    ]);

    $connection = DB::connection();
    $connection->enableQueryLog();
    $connection->flushQueryLog();

    $this->get(route('threads.index'))->assertOk();
    $tenRowQueryCount = count($connection->getQueryLog());

    Thread::factory()->count(90)->create([
        'category_id' => $category->getKey(),
        'user_id' => $user->getKey(),
    ]);
    $connection->flushQueryLog();

    $this->get(route('threads.index'))->assertOk();
    $hundredRowQueryCount = count($connection->getQueryLog());
    $connection->disableQueryLog();

    expect($hundredRowQueryCount)->toBe($tenRowQueryCount);
});

test('deleting a discussion removes its child replies according to the cascade rule', function () {
    $thread = Thread::factory()->create();
    $reply = Reply::factory()->create(['thread_id' => $thread->getKey()]);

    $this->actingAs($thread->user)
        ->delete(route('threads.destroy', $thread))
        ->assertRedirect(route('threads.index'));

    $this->assertDatabaseMissing('threads', ['id' => $thread->getKey()]);
    $this->assertDatabaseMissing('replies', ['id' => $reply->getKey()]);
});

test('an update can keep the current category name under the unique rule', function () {
    $admin = User::factory()->create();
    $admin->role = 'admin';
    $admin->save();
    $category = Category::factory()->create(['name' => 'Limbus Archive']);

    $this->actingAs($admin)
        ->put(route('admin.categories.update', $category), [
            'name' => 'Limbus Archive',
            'description' => 'Updated description.',
        ])
        ->assertRedirect(route('admin.lookups.index'))
        ->assertSessionHas('status', 'Community updated.');
});

test('admins cannot delete a community that still owns discussions', function () {
    $thread = Thread::factory()->create();
    $admin = User::factory()->create();
    $admin->role = 'admin';
    $admin->save();

    $this->actingAs($admin)
        ->delete(route('admin.categories.destroy', $thread->category))
        ->assertRedirect(route('admin.lookups.index'))
        ->assertSessionHas('status', 'A community with discussions cannot be deleted.');

    $this->assertDatabaseHas('categories', ['id' => $thread->category_id]);
});

test('a reply cannot be moved underneath itself or one of its descendants', function () {
    $thread = Thread::factory()->create();
    $owner = User::factory()->create();
    $parent = Reply::factory()->create([
        'thread_id' => $thread->getKey(),
        'user_id' => $owner->getKey(),
    ]);
    $child = Reply::factory()->create([
        'thread_id' => $thread->getKey(),
        'parent_id' => $parent->getKey(),
    ]);

    $this->actingAs($owner)
        ->patch(route('threads.replies.update', [$thread, $parent]), [
            'content' => 'A cyclic move should fail.',
            'parent_id' => $child->getKey(),
        ])
        ->assertSessionHasErrors('parent_id');

    $this->assertDatabaseHas('replies', [
        'id' => $parent->getKey(),
        'parent_id' => null,
    ]);
});

test('reply forms reject a parent from a different discussion', function () {
    $thread = Thread::factory()->create();
    $otherThread = Thread::factory()->create();
    $foreignParent = Reply::factory()->create(['thread_id' => $otherThread->getKey()]);

    $this->actingAs(User::factory()->create())
        ->post(route('threads.replies.store', $thread), [
            'content' => 'This reply has a foreign parent.',
            'parent_id' => $foreignParent->getKey(),
        ])
        ->assertSessionHasErrors('parent_id');

    $this->assertDatabaseMissing('replies', ['content' => 'This reply has a foreign parent.']);
});

test('spoiler settings persist and appear on the discussion page', function () {
    $thread = Thread::factory()->create(['is_spoiler' => false]);

    $this->actingAs($thread->user)
        ->put(route('threads.update', $thread), [
            'title' => $thread->title,
            'content' => $thread->content,
            'is_spoiler' => true,
        ])
        ->assertRedirect(route('threads.show', $thread));

    $this->assertDatabaseHas('threads', [
        'id' => $thread->getKey(),
        'is_spoiler' => true,
    ]);

    $this->get(route('threads.show', $thread))
        ->assertOk()
        ->assertSee('Spoiler');
});
