<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the root route displays the landing page', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('Project Moon Board');
});
