<?php

use App\Models\Reply;
use App\Models\ReplyVote;
use App\Models\Thread;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('deleting a discussion removes its replies and reply votes', function () {
    $thread = Thread::factory()->create();
    $parent = Reply::factory()->create(['thread_id' => $thread->getKey()]);
    $child = Reply::factory()->create([
        'thread_id' => $thread->getKey(),
        'parent_id' => $parent->getKey(),
    ]);
    $replyVote = ReplyVote::factory()->create(['reply_id' => $child->getKey()]);

    $this->actingAs($thread->user)
        ->delete(route('threads.destroy', $thread))
        ->assertRedirect(route('threads.index'));

    $this->assertDatabaseMissing('threads', ['id' => $thread->getKey()]);
    $this->assertDatabaseMissing('replies', ['id' => $parent->getKey()]);
    $this->assertDatabaseMissing('replies', ['id' => $child->getKey()]);
    $this->assertDatabaseMissing('reply_votes', ['id' => $replyVote->getKey()]);
});

test('deleting a reply keeps its child replies under a deleted comment marker', function () {
    $thread = Thread::factory()->create();
    $replyOwner = User::factory()->create();
    $parent = Reply::factory()->create([
        'user_id' => $replyOwner->getKey(),
        'thread_id' => $thread->getKey(),
        'content' => 'Parent comment content',
    ]);
    $child = Reply::factory()->create([
        'thread_id' => $thread->getKey(),
        'parent_id' => $parent->getKey(),
        'content' => 'Child comment content',
    ]);

    $this->actingAs($replyOwner)
        ->delete(route('threads.replies.destroy', [$thread, $parent]))
        ->assertRedirect(route('threads.show', $thread));

    $this->assertSoftDeleted('replies', ['id' => $parent->getKey()]);
    $this->assertDatabaseHas('replies', [
        'id' => $child->getKey(),
        'parent_id' => $parent->getKey(),
    ]);

    $response = $this->get(route('threads.show', $thread))
        ->assertOk()
        ->assertSee('[Deleted Comment]')
        ->assertSee('Child comment content')
        ->assertDontSee('Parent comment content');

    $this->assertSame(1, substr_count((string) $response->getContent(), 'class="theatre-reply-action"'));
});

test('new replies cannot target deleted comments but can target their active children', function () {
    $thread = Thread::factory()->create();
    $replyOwner = User::factory()->create();
    $parent = Reply::factory()->create([
        'thread_id' => $thread->getKey(),
        'content' => 'Deleted parent',
    ]);
    $child = Reply::factory()->create([
        'thread_id' => $thread->getKey(),
        'parent_id' => $parent->getKey(),
    ]);
    $parent->delete();

    $this->actingAs($replyOwner)
        ->from(route('threads.show', $thread))
        ->post(route('threads.replies.store', $thread), [
            'parent_id' => $parent->getKey(),
            'content' => 'Cannot attach here',
        ])
        ->assertSessionHasErrors('parent_id');

    $this->assertDatabaseMissing('replies', ['content' => 'Cannot attach here']);

    $this->post(route('threads.replies.store', $thread), [
        'parent_id' => $child->getKey(),
        'content' => 'Reply to active child',
    ])->assertRedirect(route('threads.show', $thread));

    $this->assertDatabaseHas('replies', [
        'parent_id' => $child->getKey(),
        'content' => 'Reply to active child',
    ]);
});
