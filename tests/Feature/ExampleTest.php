<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('home redirects to students', function () {
    $response = $this->get('/');

    $response->assertRedirect('/students');
});
