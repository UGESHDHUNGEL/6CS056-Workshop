<?php

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

function makeCourseFor(User $user, array $overrides = []): Course
{
    return $user->courses()->create(array_merge([
        'name' => 'Course '.uniqid(),
        'description' => 'Desc',
        'duration' => 4,
        'fee' => 100.00,
        'difficulty' => 'Easy',
        'is_active' => true,
    ], $overrides));
}

test('guest is redirected to login when accessing protected courses route', function () {
    $this->get('/courses')->assertRedirect('/login');
});

test('guest can view registration page', function () {
    $this->get('/register')->assertOk()->assertSee('Register');
});

test('guest can view login page', function () {
    $this->get('/login')->assertOk()->assertSee('Login');
});

test('user can register successfully and becomes authenticated as role user', function () {
    $response = $this->post('/register', [
        'name' => 'New User',
        'email' => 'newuser@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertRedirect(route('courses.index'));
    $this->assertAuthenticated();
    $user = User::where('email', 'newuser@example.com')->first();
    expect($user)->not->toBeNull();
    expect($user->role)->toBe('user');
    expect(Hash::check('password123', $user->password))->toBeTrue();
});

test('registration rejects duplicate email', function () {
    User::factory()->create(['email' => 'dupe@example.com']);

    $response = $this->from('/register')->post('/register', [
        'name' => 'Another',
        'email' => 'dupe@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertRedirect('/register');
    $response->assertSessionHasErrors('email');
    $this->assertGuest();
});

test('registration rejects invalid email missing fields and mismatched passwords', function () {
    $response = $this->from('/register')->post('/register', [
        'name' => '',
        'email' => 'not-an-email',
        'password' => 'password123',
        'password_confirmation' => 'different123',
    ]);

    $response->assertRedirect('/register');
    $response->assertSessionHasErrors(['name', 'email', 'password']);
    $this->assertGuest();
});

test('registration cannot assign admin role', function () {
    $this->post('/register', [
        'name' => 'Sneaky',
        'email' => 'sneaky@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => 'admin',
    ])->assertRedirect(route('courses.index'));

    $user = User::where('email', 'sneaky@example.com')->firstOrFail();
    expect($user->role)->toBe('user');
});

test('user can login with correct credentials', function () {
    $user = User::factory()->create([
        'password' => 'secret123',
    ]);

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'secret123',
    ]);

    $response->assertRedirect(route('courses.index'));
    $this->assertAuthenticatedAs($user);
});

test('login rejects incorrect credentials with generic message', function () {
    $user = User::factory()->create([
        'password' => 'secret123',
    ]);

    $response = $this->from('/login')->post('/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    $response->assertRedirect('/login');
    $response->assertSessionHasErrors('email');
    $this->assertGuest();
    // should not reveal whether email exists - same key/message used; ensure no "password" specific leak
    expect(session('errors')->get('email')[0])->toBe('The provided credentials do not match our records.');
});

test('logout logs user out and invalidates session', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/logout');

    $response->assertRedirect(route('login'));
    $this->assertGuest();
});

test('protected routes are inaccessible after logout', function () {
    $user = User::factory()->create();
    $this->actingAs($user)->post('/logout')->assertRedirect(route('login'));

    $this->get('/courses')->assertRedirect('/login');
    $this->get('/students')->assertRedirect('/login');
});

test('user sees only own courses but admin sees all courses', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $userA = User::factory()->create(['role' => 'user']);
    $userB = User::factory()->create(['role' => 'user']);

    $courseA = makeCourseFor($userA, ['name' => 'Course A']);
    $courseB = makeCourseFor($userB, ['name' => 'Course B']);

    $this->actingAs($userA)->get('/courses')
        ->assertOk()
        ->assertSee('Course A')
        ->assertDontSee('Course B');

    $this->actingAs($admin)->get('/courses')
        ->assertOk()
        ->assertSee('Course A')
        ->assertSee('Course B');
});

test('user can create course and ownership is set to authenticated user', function () {
    $user = User::factory()->create(['role' => 'user']);

    $response = $this->actingAs($user)->post('/courses', [
        'name' => 'My Course',
        'description' => 'desc',
        'duration' => 6,
        'fee' => 199.99,
        'difficulty' => 'Medium',
        'is_active' => '1',
        'user_id' => 999, // should be ignored
    ]);

    $response->assertRedirect(route('courses.index'));
    $course = Course::where('name', 'My Course')->firstOrFail();
    expect($course->user_id)->toBe($user->id);
});

test('user cannot view edit update or delete another users course', function () {
    $userA = User::factory()->create(['role' => 'user']);
    $userB = User::factory()->create(['role' => 'user']);
    $courseB = makeCourseFor($userB, ['name' => 'B Course']);

    $this->actingAs($userA)->get(route('courses.show', $courseB))->assertForbidden();
    $this->actingAs($userA)->get(route('courses.edit', $courseB))->assertForbidden();
    $this->actingAs($userA)->put(route('courses.update', $courseB), [
        'name' => 'Hacked',
        'description' => 'x',
        'duration' => 1,
        'fee' => 1,
        'difficulty' => 'Easy',
        'is_active' => '1',
    ])->assertForbidden();
    $this->actingAs($userA)->delete(route('courses.destroy', $courseB))->assertForbidden();

    expect(Course::find($courseB->id)->name)->toBe('B Course');
});

test('admin can view edit update and delete any course', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $owner = User::factory()->create(['role' => 'user']);
    $course = makeCourseFor($owner, ['name' => 'Owner Course']);

    $this->actingAs($admin)->get(route('courses.show', $course))->assertOk()->assertSee('Owner Course');
    $this->actingAs($admin)->get(route('courses.edit', $course))->assertOk();

    $this->actingAs($admin)->put(route('courses.update', $course), [
        'name' => 'Admin Updated',
        'description' => 'updated',
        'duration' => 8,
        'fee' => 300,
        'difficulty' => 'Hard',
        'is_active' => '1',
    ])->assertRedirect(route('courses.show', $course));

    expect($course->fresh()->name)->toBe('Admin Updated');
    expect($course->fresh()->user_id)->toBe($owner->id); // ownership preserved

    $this->actingAs($admin)->delete(route('courses.destroy', $course))->assertRedirect(route('courses.index'));
    expect(Course::find($course->id))->toBeNull();
});

test('owner can manage own course', function () {
    $user = User::factory()->create(['role' => 'user']);
    $course = makeCourseFor($user, ['name' => 'Mine']);

    $this->actingAs($user)->get(route('courses.show', $course))->assertOk();
    $this->actingAs($user)->put(route('courses.update', $course), [
        'name' => 'Mine Updated',
        'description' => 'd',
        'duration' => 2,
        'fee' => 10,
        'difficulty' => 'Easy',
        'is_active' => '1',
    ])->assertRedirect(route('courses.show', $course));

    expect($course->fresh()->name)->toBe('Mine Updated');
});

test('authenticated users can access and perform student CRUD and students are shared', function () {
    $userA = User::factory()->create(['role' => 'user']);
    $userB = User::factory()->create(['role' => 'user']);

    $this->actingAs($userA)->post(route('students.store'), [
        'name' => 'Student One',
        'email' => 'student1@example.com',
        'phone' => '1234567890',
        'address' => 'Addr',
        'date_of_birth' => '2000-01-01',
    ])->assertRedirect(route('students.index'));

    $student = Student::where('email', 'student1@example.com')->firstOrFail();

    // shared: user B can see and edit
    $this->actingAs($userB)->get(route('students.index'))->assertOk()->assertSee('Student One');
    $this->actingAs($userB)->get(route('students.edit', $student))->assertOk();
    $this->actingAs($userB)->put(route('students.update', $student), [
        'name' => 'Student Updated',
        'email' => 'student1@example.com',
        'phone' => '999',
        'address' => 'New',
        'date_of_birth' => '2000-01-01',
    ])->assertRedirect(route('students.show', $student));

    expect($student->fresh()->name)->toBe('Student Updated');

    $this->actingAs($userA)->delete(route('students.destroy', $student))->assertRedirect(route('students.index'));
    expect(Student::find($student->id))->toBeNull();
});

test('password is stored hashed not plain text', function () {
    $this->post('/register', [
        'name' => 'Hash Check',
        'email' => 'hash@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $user = User::where('email', 'hash@example.com')->firstOrFail();
    expect($user->password)->not->toBe('password123');
    expect(Hash::check('password123', $user->password))->toBeTrue();
});
