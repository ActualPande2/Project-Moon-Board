<?php

use App\Models\Thread;

test('thread excerpts strip markup and stay within the feed limit', function () {
    $thread = new Thread;
    $thread->content = '<p>'.str_repeat('Moon archive ', 40).'</p>';

    expect($thread->excerpt)->not->toContain('<p>');
    expect($thread->excerpt)->toHaveLength(343);
});
