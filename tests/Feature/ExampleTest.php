<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guest visiting home is redirected to login', function () {
    $response = $this->get('/');

    $response->assertRedirect(route('login'));
});

test('authenticated user visiting home is redirected to courses', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get('/');

    $response->assertRedirect(route('courses.index'));
});
