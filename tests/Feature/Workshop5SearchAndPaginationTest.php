<?php

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

function createCourseFor(User $user, string $name): void
{
    $user->courses()->create([
        'name' => $name,
        'duration' => 6,
        'fee' => 250,
        'difficulty' => 'Medium',
        'is_active' => true,
    ]);
}

test('guests cannot use the search and data endpoints', function () {
    $this->get('/courses/search')->assertRedirect('/login');
    $this->get('/students/data')->assertRedirect('/login');
    $this->getJson('/courses/search')->assertUnauthorized();
    $this->getJson('/students/data')->assertUnauthorized();
});

test('course search only returns the users own matching courses', function () {
    $owner = User::factory()->create(['role' => 'user']);
    $otherUser = User::factory()->create(['role' => 'user']);
    createCourseFor($owner, 'Laravel Basics');
    createCourseFor($owner, 'Python Basics');
    createCourseFor($otherUser, 'Advanced Laravel');

    $this->actingAs($owner)->getJson('/courses/search?search=laravel')
        ->assertOk()
        ->assertJsonCount(1)
        ->assertJsonPath('0.name', 'Laravel Basics');

    // An empty search must not leak other users' courses either
    $this->actingAs($owner)->getJson('/courses/search?search=')
        ->assertOk()
        ->assertJsonCount(2);
});

test('admin course search covers every user without exposing owner emails', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $owner = User::factory()->create(['role' => 'user', 'name' => 'Course Owner']);
    createCourseFor($admin, 'Laravel Basics');
    createCourseFor($owner, 'Advanced Laravel');
    createCourseFor($owner, 'Python Basics');

    $this->actingAs($admin)->getJson('/courses/search?search=laravel')
        ->assertOk()
        ->assertJsonCount(2)
        ->assertJsonPath('0.user.name', 'Course Owner')
        ->assertJsonMissingPath('0.user.email');
});

test('course search returns an empty list when nothing matches', function () {
    $user = User::factory()->create();
    createCourseFor($user, 'Laravel Basics');

    $this->actingAs($user)->getJson('/courses/search?search=cooking')
        ->assertOk()
        ->assertExactJson([]);
});

test('student page does not query students', function () {
    Student::factory()->create(['name' => 'Jane Doe']);
    $user = User::factory()->create();

    DB::enableQueryLog();

    $this->actingAs($user)->get('/students')
        ->assertOk()
        ->assertSee('student-table-body', false)
        ->assertDontSee('Jane Doe');

    expect(collect(DB::getQueryLog())->pluck('query')->filter(fn (string $sql) => str_contains($sql, 'students')))
        ->toBeEmpty();
});

test('student data is paginated ten per page', function (string $query, int $expectedCount, int $expectedPage) {
    Student::factory()->count(47)->create();

    $this->actingAs(User::factory()->create())->getJson("/students/data{$query}")
        ->assertOk()
        ->assertJsonCount($expectedCount, 'students')
        ->assertJsonPath('current_page', $expectedPage)
        ->assertJsonPath('last_page', 5);
})->with([
    'defaults to the first page' => ['', 10, 1],
    'middle page' => ['?page=2', 10, 2],
    'last page holds the remainder' => ['?page=5', 7, 5],
    'past the end falls back to the last page' => ['?page=99', 7, 5],
]);

test('consecutive student pages do not repeat records', function () {
    Student::factory()->count(20)->create();
    $this->actingAs(User::factory()->create());

    $ids = collect([1, 2])->flatMap(
        fn (int $page) => $this->getJson("/students/data?page={$page}")->json('students.*.id')
    );

    expect($ids->unique())->toHaveCount(20);
});

test('student search matches name, email and phone and paginates the matches', function () {
    Student::factory()->count(12)->sequence(fn ($sequence) => [
        'name' => "John Number {$sequence->index}",
        'email' => "person{$sequence->index}@example.com",
        'phone' => '9800000000',
    ])->create();
    Student::factory()->create(['name' => 'Sita Rai', 'email' => 'sita@college.test', 'phone' => '9711111111']);
    $this->actingAs(User::factory()->create());

    $this->getJson('/students/data?search=john&page=2')
        ->assertJsonCount(2, 'students')
        ->assertJsonPath('last_page', 2);
    $this->getJson('/students/data?search=college.test')->assertJsonPath('students.*.name', ['Sita Rai']);
    $this->getJson('/students/data?search=97111')->assertJsonPath('students.*.name', ['Sita Rai']);
});

test('student search with no matches returns one empty page', function () {
    $this->actingAs(User::factory()->create())->getJson('/students/data?search=nobody')
        ->assertOk()
        ->assertExactJson(['students' => [], 'current_page' => 1, 'last_page' => 1]);
});

test('invalid student page numbers are rejected', function (string $page) {
    $this->actingAs(User::factory()->create())->getJson("/students/data?page={$page}")
        ->assertUnprocessable()
        ->assertJsonValidationErrors('page');
})->with(['0', '-1', 'abc']);
