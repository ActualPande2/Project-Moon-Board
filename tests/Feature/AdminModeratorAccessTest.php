<?php

use App\Models\Reply;
use App\Models\Report;
use App\Models\Thread;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;

uses(RefreshDatabase::class);

test('the premade admin can access every admin section', function () {
    $this->seed(AdminUserSeeder::class);
    $admin = User::query()->where('email', 'admin@example.com')->firstOrFail();

    $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->assertSee('Overview');
    $this->get(route('admin.moderation.index'))->assertOk()->assertSee('Content moderation');
    $this->get(route('admin.users.index'))->assertOk()->assertSee('User management');
    $this->get(route('admin.tags.index'))->assertOk()->assertSee('Tag management');
    $this->get(route('admin.lookups.index'))->assertOk()->assertSee('Game community settings');
});

test('the admin can promote a user to moderator and demote them again', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $member = User::factory()->create(['role' => 'user']);

    $this->actingAs($admin)
        ->patch(route('admin.users.role.update', $member), ['role' => 'moderator'])
        ->assertRedirect()
        ->assertSessionHas('status', 'User role updated.');

    $this->assertDatabaseHas('users', ['id' => $member->getKey(), 'role' => 'moderator']);

    $this->patch(route('admin.users.role.update', $member), ['role' => 'user'])->assertRedirect();

    $this->assertDatabaseHas('users', ['id' => $member->getKey(), 'role' => 'user']);

    $this->patch(route('admin.users.role.update', $member), ['role' => 'admin'])
        ->assertSessionHasErrors('role');
    $this->assertDatabaseMissing('users', ['id' => $member->getKey(), 'role' => 'admin']);
});

test('moderators can access overview and content moderation and review reports', function () {
    $moderator = User::factory()->create(['role' => 'moderator']);
    $report = Report::factory()->create();

    $this->actingAs($moderator)->get(route('admin.dashboard'))->assertOk()->assertSee('Overview');
    $this->get(route('admin.moderation.index'))
        ->assertOk()
        ->assertSee($report->reporter->name)
        ->assertSee('Mark reviewed');
    $this->patch(route('admin.moderation.reports.update', $report), ['status' => 'reviewed'])
        ->assertRedirect()
        ->assertSessionHas('status', 'Report status updated.');

    $this->assertDatabaseHas('reports', ['id' => $report->getKey(), 'status' => 'reviewed']);
});

test('moderators cannot open user tag or community management or change roles', function () {
    $moderator = User::factory()->create(['role' => 'moderator']);
    $member = User::factory()->create(['role' => 'user']);

    $this->actingAs($moderator)->get(route('admin.users.index'))->assertForbidden();
    $this->get(route('admin.tags.index'))->assertForbidden();
    $this->get(route('admin.lookups.index'))->assertForbidden();
    $this->patch(route('admin.users.role.update', $member), ['role' => 'moderator'])->assertForbidden();

    $this->assertDatabaseHas('users', ['id' => $member->getKey(), 'role' => 'user']);
});

test('moderators can delete threads and replies', function () {
    $moderator = User::factory()->create(['role' => 'moderator']);
    $thread = Thread::factory()->create();

    $this->actingAs($moderator)
        ->delete(route('threads.destroy', $thread))
        ->assertRedirect(route('threads.index'));
    $this->assertDatabaseMissing('threads', ['id' => $thread->getKey()]);

    $secondThread = Thread::factory()->create();
    $reply = Reply::factory()->create(['thread_id' => $secondThread->getKey()]);

    $this->delete(route('threads.replies.destroy', [$secondThread, $reply]))
        ->assertRedirect(route('threads.show', $secondThread));
    $this->assertSoftDeleted('replies', ['id' => $reply->getKey()]);
});

test('regular users cannot access admin or moderator routes', function () {
    $member = User::factory()->create(['role' => 'user']);

    $this->actingAs($member)->get(route('admin.dashboard'))->assertForbidden();
    $this->get(route('admin.moderation.index'))->assertForbidden();
    $this->get(route('admin.users.index'))->assertForbidden();
});

test('an admin cannot change their own role', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)
        ->patch(route('admin.users.role.update', $admin), ['role' => 'user'])
        ->assertForbidden();

    $this->assertDatabaseHas('users', ['id' => $admin->getKey(), 'role' => 'admin']);

    $member = User::factory()->create(['role' => 'user']);
    $this->actingAs($member)
        ->put(route('profile.update'), [
            'name' => $member->name,
            'email' => $member->email,
            'role' => 'moderator',
        ])
        ->assertRedirect(route('profile.show'));

    $this->assertDatabaseHas('users', ['id' => $member->getKey(), 'role' => 'user']);
});

test('the existing admin account cannot be demoted and has no deletion endpoint', function () {
    $this->seed(AdminUserSeeder::class);
    $admin = User::query()->where('email', 'admin@example.com')->firstOrFail();

    $this->actingAs($admin)
        ->patch(route('admin.users.role.update', $admin), ['role' => 'moderator'])
        ->assertForbidden();

    $this->assertDatabaseHas('users', ['id' => $admin->getKey(), 'role' => 'admin']);
    expect(Route::has('admin.users.destroy'))->toBeFalse();
});
