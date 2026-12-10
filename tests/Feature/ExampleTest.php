<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('home page loads successfully', function () {
    $response = $this->get('/');

    $response->assertOk()
        ->assertSee('Kelurahan Ngawi');
});
