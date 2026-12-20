<?php

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

function validCoursePayload(array $overrides = []): array
{
    return array_merge([
        'name' => 'Laravel Fundamentals',
        'description' => 'Core MVC, routing, and authentication.',
        'duration' => 6,
        'fee' => 250.00,
        'difficulty' => 'Medium',
        'is_active' => '1',
    ], $overrides);
}

test('1. user can register successfully and sees authenticated navbar', function () {
    $this->get('/register')
        ->assertOk()
        ->assertSee('Register')
        ->assertSee('Login')
        ->assertDontSee('Log Out');

    $response = $this->post('/register', [
        'name' => 'Alice Student',
        'email' => 'alice@example.com',
        'password' => 'Password@123',
        'password_confirmation' => 'Password@123',
    ]);

    $response->assertRedirect('/courses');
    $this->assertAuthenticated();

    $this->get('/courses')
        ->assertOk()
        ->assertSee('Alice Student (user)')
        ->assertSee('Log Out');
});

test('2. registration validates required, unique, and confirmed inputs', function () {
    User::factory()->create(['email' => 'taken@example.com']);

    $this->from('/register')
        ->post('/register', [
            'name' => '',
            'email' => 'not-an-email',
            'password' => 'short',
            'password_confirmation' => 'mismatch',
        ])
        ->assertRedirect('/register')
        ->assertSessionHasErrors(['name', 'email', 'password']);

    $this->from('/register')
        ->post('/register', [
            'name' => 'Duplicate',
            'email' => 'taken@example.com',
            'password' => 'Password@123',
            'password_confirmation' => 'Password@123',
        ])
        ->assertRedirect('/register')
        ->assertSessionHasErrors(['email']);

    $this->assertGuest();
});

test('3. registered user gets default user role and cannot escalate role via request', function () {
    $this->post('/register', [
        'name' => 'Mallory',
        'email' => 'mallory@example.com',
        'password' => 'Password@123',
        'password_confirmation' => 'Password@123',
        'role' => 'admin',
    ])->assertRedirect('/courses');

    $user = User::where('email', 'mallory@example.com')->firstOrFail();
    expect($user->role)->toBe('user');
});

test('4. registered user can log in successfully', function () {
    $user = User::factory()->create([
        'email' => 'bob@example.com',
        'password' => Hash::make('Secret@123'),
        'role' => 'user',
    ]);

    $this->get('/login')->assertOk();

    $response = $this->post('/login', [
        'email' => 'bob@example.com',
        'password' => 'Secret@123',
    ]);

    $response->assertRedirect('/courses');
    $this->assertAuthenticatedAs($user);
});

test('5. invalid login returns generic error message', function () {
    User::factory()->create([
        'email' => 'bob@example.com',
        'password' => Hash::make('Secret@123'),
    ]);

    $wrongPassword = $this->from('/login')->post('/login', [
        'email' => 'bob@example.com',
        'password' => 'WrongPassword',
    ]);

    $wrongPassword->assertRedirect('/login')
        ->assertSessionHasErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);

    $unknownEmail = $this->from('/login')->post('/login', [
        'email' => 'nobody@example.com',
        'password' => 'Secret@123',
    ]);

    $unknownEmail->assertRedirect('/login')
        ->assertSessionHasErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);

    $this->assertGuest();
});

test('6. unauthenticated requests to protected routes redirect to login', function () {
    $owner = User::factory()->create();
    $course = $owner->courses()->create(validCoursePayload());

    $this->get('/courses')->assertRedirect('/login');
    $this->get('/courses/create')->assertRedirect('/login');
    $this->post('/courses', validCoursePayload())->assertRedirect('/login');
    $this->get("/courses/{$course->id}")->assertRedirect('/login');
    $this->get("/courses/{$course->id}/edit")->assertRedirect('/login');
    $this->put("/courses/{$course->id}", validCoursePayload())->assertRedirect('/login');
    $this->delete("/courses/{$course->id}")->assertRedirect('/login');

    $this->get('/students')->assertRedirect('/login');
    $this->get('/students/create')->assertRedirect('/login');
});

test('7. logout ends session, prevents browser back-button caching, and blocks subsequent protected access', function () {
    $user = User::factory()->create();

    $coursesResponse = $this->actingAs($user)->get('/courses')->assertOk();

    $cacheControl = (string) $coursesResponse->headers->get('Cache-Control');
    expect($cacheControl)
        ->toContain('no-store')
        ->toContain('no-cache')
        ->toContain('must-revalidate')
        ->and($coursesResponse->headers->get('Pragma'))->toBe('no-cache')
        ->and($coursesResponse->headers->get('Expires'))->toBe('Sat, 01 Jan 2000 00:00:00 GMT');

    $coursesResponse->assertSee('event.persisted', false);

    $this->post('/logout')
        ->assertRedirect('/login');

    $this->assertGuest();
    $this->get('/courses')->assertRedirect('/login');
    $this->get('/students')->assertRedirect('/login');
});

test('8. session id is regenerated on login and invalidated on logout', function () {
    User::factory()->create([
        'email' => 'session@example.com',
        'password' => Hash::make('Password@123'),
    ]);

    $this->get('/login')->assertOk();
    $guestSessionId = session()->getId();

    $this->post('/login', [
        'email' => 'session@example.com',
        'password' => 'Password@123',
    ])->assertRedirect('/courses');

    $authenticatedSessionId = session()->getId();
    expect($authenticatedSessionId)->not->toBe($guestSessionId);

    $this->post('/logout')->assertRedirect('/login');

    $postLogoutSessionId = session()->getId();
    expect($postLogoutSessionId)->not->toBe($authenticatedSessionId);
});

test('9. passwords are stored hashed and never in plain text', function () {
    $plainPassword = 'MySuperSecret@123';

    $this->post('/register', [
        'name' => 'Hash Check',
        'email' => 'hash@example.com',
        'password' => $plainPassword,
        'password_confirmation' => $plainPassword,
    ])->assertRedirect('/courses');

    $user = User::where('email', 'hash@example.com')->firstOrFail();

    expect($user->getRawOriginal('password'))
        ->not->toBe($plainPassword)
        ->and(Hash::check($plainPassword, $user->password))->toBeTrue();
});

test('10. regular user can manage own courses but receives 403 on another users course', function () {
    $owner = User::factory()->create(['role' => 'user']);
    $otherUser = User::factory()->create(['role' => 'user']);

    $ownCourse = $owner->courses()->create(validCoursePayload(['name' => 'Owner Course']));
    $otherCourse = $otherUser->courses()->create(validCoursePayload(['name' => 'Other User Course']));

    $this->actingAs($owner)->get('/courses')
        ->assertOk()
        ->assertSee('Owner Course')
        ->assertDontSee('Other User Course');

    $this->actingAs($owner)->get('/courses/create')->assertOk();
    $this->actingAs($owner)->get("/courses/{$ownCourse->id}")->assertOk()->assertSee('Owner Course');
    $this->actingAs($owner)->get("/courses/{$ownCourse->id}/edit")->assertOk()->assertSee('Owner Course');

    $this->actingAs($owner)->put("/courses/{$ownCourse->id}", validCoursePayload([
        'name' => 'Updated Owner Course',
        'description' => '',
    ]))->assertRedirect('/courses');

    expect($ownCourse->fresh()->name)->toBe('Updated Owner Course')
        ->and($ownCourse->fresh()->description)->toBeNull();

    $this->actingAs($owner)->get("/courses/{$otherCourse->id}")->assertForbidden();
    $this->actingAs($owner)->get("/courses/{$otherCourse->id}/edit")->assertForbidden();
    $this->actingAs($owner)->put("/courses/{$otherCourse->id}", validCoursePayload(['name' => 'Hacked']))->assertForbidden();
    $this->actingAs($owner)->delete("/courses/{$otherCourse->id}")->assertForbidden();

    expect($otherCourse->fresh()->name)->toBe('Other User Course');

    $this->actingAs($owner)->delete("/courses/{$ownCourse->id}")->assertRedirect('/courses');
    expect(Course::find($ownCourse->id))->toBeNull();
});

test('11. admin can manage courses across all users and access students', function () {
    $this->seed(AdminSeeder::class);

    $admin = User::where('email', 'admin@example.com')->firstOrFail();
    expect($admin->role)->toBe('admin')
        ->and(Hash::check('Admin@123', $admin->password))->toBeTrue();

    $userA = User::factory()->create(['name' => 'User A', 'role' => 'user']);
    $userB = User::factory()->create(['name' => 'User B', 'role' => 'user']);

    $courseA = $userA->courses()->create(validCoursePayload(['name' => 'Course Alpha']));
    $courseB = $userB->courses()->create(validCoursePayload(['name' => 'Course Beta']));

    Student::create([
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'phone' => '9800000000',
    ]);

    $this->post('/login', [
        'email' => 'admin@example.com',
        'password' => 'Admin@123',
    ])->assertRedirect('/courses');

    $this->get('/courses')
        ->assertOk()
        ->assertSee('Course Alpha')
        ->assertSee('Course Beta');

    $this->get("/courses/{$courseA->id}")->assertOk()->assertSee('Course Alpha');
    $this->get("/courses/{$courseB->id}/edit")->assertOk()->assertSee('Course Beta');

    $this->put("/courses/{$courseA->id}", validCoursePayload(['name' => 'Course Alpha Edited']))
        ->assertRedirect('/courses');

    expect($courseA->fresh()->name)->toBe('Course Alpha Edited');

    $this->delete("/courses/{$courseB->id}")->assertRedirect('/courses');
    expect(Course::find($courseB->id))->toBeNull();

    $this->get('/students')->assertOk();
    $this->getJson('/students/data')->assertOk()->assertJsonPath('students.0.name', 'Jane Doe');
});

test('12. course user_id is set from authenticated user and ignores client-supplied user_id', function () {
    $authenticatedUser = User::factory()->create(['role' => 'user']);
    $otherUser = User::factory()->create(['role' => 'user']);

    $this->actingAs($authenticatedUser)
        ->post('/courses', validCoursePayload([
            'name' => 'Server Owned Course',
            'user_id' => $otherUser->id,
        ]))
        ->assertRedirect('/courses');

    $course = Course::where('name', 'Server Owned Course')->firstOrFail();
    expect((int) $course->user_id)->toBe((int) $authenticatedUser->id);

    $this->actingAs($authenticatedUser)
        ->put("/courses/{$course->id}", validCoursePayload([
            'name' => 'Still Server Owned',
            'user_id' => $otherUser->id,
        ]))
        ->assertRedirect('/courses');

    expect((int) $course->fresh()->user_id)->toBe((int) $authenticatedUser->id);
});
