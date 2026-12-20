<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('course form keeps the entered values and shows messages after a validation error', function () {
    $this->actingAs(User::factory()->create());

    $this->from('/courses/create')
        ->followingRedirects()
        ->post('/courses', [
            'name' => '',
            'description' => 'Kept description',
            'duration' => 6,
            'fee' => 250,
            'difficulty' => 'Hard',
        ])
        ->assertOk()
        ->assertSee('The name field is required.')
        ->assertSee('Kept description')
        ->assertSeeInOrder(['value="Hard"', 'selected', 'Hard'], false);
});

test('course edit form selects the saved difficulty', function () {
    $user = User::factory()->create();
    $course = $user->courses()->create([
        'name' => 'Laravel Basics',
        'duration' => 6,
        'fee' => 250,
        'difficulty' => 'Medium',
    ]);

    $html = $this->actingAs($user)->get("/courses/{$course->id}/edit")->assertOk()->getContent();

    expect($html)->toMatch('/value="Medium"\s+selected/')
        ->and(substr_count($html, 'selected'))->toBe(1);
});
