<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_and_receives_default_user_role(): void
    {
        $this->get('/register')
            ->assertOk()
            ->assertSee('Register')
            ->assertSee('Login')
            ->assertDontSee('Log Out');

        $response = $this->post('/register', [
            'name' => 'Workshop User',
            'email' => 'workshop@example.com',
            'password' => 'Password@123',
            'password_confirmation' => 'Password@123',
            'role' => 'admin',
        ]);

        $response->assertRedirect('/courses');
        $this->assertAuthenticated();

        $user = User::where('email', 'workshop@example.com')->firstOrFail();
        $this->assertSame('user', $user->role);
        $this->assertTrue(Hash::check('Password@123', $user->password));
        $this->assertNotSame('Password@123', $user->password);
    }

    public function test_registration_validation_rejects_invalid_and_duplicate_inputs(): void
    {
        User::factory()->create(['email' => 'taken@example.com']);

        $this->post('/register', [
            'name' => '',
            'email' => 'not-an-email',
            'password' => 'Password@123',
            'password_confirmation' => 'mismatch',
        ])->assertSessionHasErrors(['name', 'email', 'password']);

        $this->post('/register', [
            'name' => 'Workshop123',
            'email' => 'valid@example.com',
            'password' => 'Password@123',
            'password_confirmation' => 'Password@123',
        ])->assertSessionHasErrors(['name']);

        $this->post('/register', [
            'name' => 'Duplicate User',
            'email' => 'taken@example.com',
            'password' => 'Password@123',
            'password_confirmation' => 'Password@123',
        ])->assertSessionHasErrors(['email']);

        $this->post('/register', [
            'name' => 'Numeric Email User',
            'email' => '1234@gmail.com',
            'password' => 'Password@123',
            'password_confirmation' => 'Password@123',
        ])->assertSessionHasErrors(['email']);
    }

    public function test_login_logout_session_regeneration_and_password_hashing(): void
    {
        $user = User::factory()->create([
            'email' => 'staff@example.com',
            'password' => 'Password@123',
        ]);

        $this->assertNotSame('Password@123', $user->password);
        $this->assertTrue(Hash::check('Password@123', $user->password));

        $this->get('/login')->assertOk();
        $sessionIdBeforeLogin = session()->getId();

        $this->post('/login', [
            'email' => 'staff@example.com',
            'password' => 'Password@123',
        ])->assertRedirect('/courses');

        $this->assertAuthenticatedAs($user);
        $this->assertNotSame($sessionIdBeforeLogin, session()->getId());

        // Authenticated users see protected nav links and are redirected away from guest routes
        $this->get('/courses')
            ->assertOk()
            ->assertSee('Courses')
            ->assertSee('Students')
            ->assertSee('Log Out');
        $this->get('/login')->assertRedirect('/courses');
        $this->get('/register')->assertRedirect('/courses');

        $this->withSession(['logout_marker' => 'present'])
            ->post('/logout')
            ->assertRedirect('/login')
            ->assertSessionMissing('logout_marker')
            ->assertSessionHas('success', 'Logged out successfully!');

        $this->assertGuest();
        $this->get('/courses')->assertRedirect('/login');
        $this->get('/students')->assertRedirect('/login');
        $this->get('/logout')->assertStatus(405);
    }

    public function test_invalid_login_returns_generic_error_without_revealing_account_existence(): void
    {
        User::factory()->create([
            'email' => 'known@example.com',
            'password' => 'Password@123',
        ]);

        $this->from('/login')->post('/login', [
            'email' => 'unknown@example.com',
            'password' => 'Password@123',
        ])->assertRedirect('/login')
            ->assertSessionHasErrors(['email' => 'The provided credentials do not match our records.']);

        $this->from('/login')->post('/login', [
            'email' => 'known@example.com',
            'password' => 'wrong-password',
        ])->assertRedirect('/login')
            ->assertSessionHasErrors(['email' => 'The provided credentials do not match our records.']);

        $this->assertGuest();
    }

    public function test_unauthenticated_users_cannot_access_protected_routes(): void
    {
        $this->get('/courses')->assertRedirect('/login');
        $this->get('/courses/create')->assertRedirect('/login');
        $this->get('/courses/1')->assertRedirect('/login');
        $this->get('/students')->assertRedirect('/login');
        $this->get('/students/create')->assertRedirect('/login');
        $this->get('/students/1')->assertRedirect('/login');
    }

    public function test_course_owner_isolation_and_spoofed_user_id_protection(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $this->actingAs($owner)->post('/courses', [
            'name' => 'Owner Course',
            'duration' => '4 weeks',
            'fee' => 150,
            'difficulty' => 'Easy',
            'is_active' => true,
            'user_id' => $other->id,
        ])->assertRedirect('/courses');

        $course = $owner->courses()->where('name', 'Owner Course')->firstOrFail();
        $this->assertSame($owner->id, $course->user_id);

        $otherCourse = $other->courses()->create([
            'name' => 'Other Course',
            'duration' => '6 weeks',
            'fee' => 250,
            'difficulty' => 'Medium',
            'is_active' => true,
        ]);

        // List isolation
        $this->actingAs($owner)
            ->get('/courses')
            ->assertOk()
            ->assertSee('Owner Course')
            ->assertDontSee('Other Course');

        // Other user cannot view, edit, update, or delete owner's course
        $this->actingAs($other)->get(route('courses.show', $course))->assertForbidden();
        $this->actingAs($other)->get(route('courses.edit', $course))->assertForbidden();
        $this->actingAs($other)->put(route('courses.update', $course), [
            'name' => 'Hacked Course',
            'duration' => '1 week',
            'fee' => 1,
            'difficulty' => 'Easy',
            'is_active' => false,
        ])->assertForbidden();
        $this->actingAs($other)->delete(route('courses.destroy', $course))->assertForbidden();

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Owner Course',
        ]);
        $this->assertDatabaseHas('courses', [
            'id' => $otherCourse->id,
            'name' => 'Other Course',
        ]);
    }

    public function test_admin_seeder_and_admin_access_to_all_courses(): void
    {
        Artisan::call('db:seed', [
            '--class' => DatabaseSeeder::class,
            '--no-interaction' => true,
        ]);

        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $this->assertSame('admin', $admin->role);

        $this->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'Admin@123',
        ])->assertRedirect('/admin/courses');

        $userA = User::factory()->create();
        $userB = User::factory()->create();
        $courseA = $userA->courses()->create([
            'name' => 'Course A',
            'duration' => '3 weeks',
            'fee' => 100,
            'difficulty' => 'Easy',
            'is_active' => true,
        ]);
        $courseB = $userB->courses()->create([
            'name' => 'Course B',
            'duration' => '5 weeks',
            'fee' => 200,
            'difficulty' => 'Hard',
            'is_active' => true,
        ]);

        // Regular users are forbidden from /admin/* routes
        $this->actingAs($userA)->get('/admin/courses')->assertForbidden();
        $this->actingAs($userA)->get('/admin/students')->assertForbidden();

        // Admin sees all courses and admin navbar links under /admin/courses and /admin/students
        $this->actingAs($admin)
            ->get('/admin/courses')
            ->assertOk()
            ->assertSee('Course A')
            ->assertSee('Course B')
            ->assertSee(route('admin.courses.index'), false)
            ->assertSee(route('admin.students.index'), false);

        $this->actingAs($admin)
            ->get('/admin/students')
            ->assertOk();

        // /courses also works for admin
        $this->actingAs($admin)
            ->get('/courses')
            ->assertOk()
            ->assertSee('Course A')
            ->assertSee('Course B');

        $this->actingAs($admin)->get(route('admin.courses.show', $courseA))->assertOk();
        $this->actingAs($admin)->get(route('admin.courses.edit', $courseB))->assertOk();
        $this->actingAs($admin)->put(route('admin.courses.update', $courseB), [
            'name' => 'Course B Updated By Admin',
            'duration' => '6 weeks',
            'fee' => 250,
            'difficulty' => 'Medium',
            'is_active' => true,
        ])->assertRedirect(route('admin.courses.show', $courseB));

        $this->assertDatabaseHas('courses', [
            'id' => $courseB->id,
            'name' => 'Course B Updated By Admin',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.courses.destroy', $courseA))
            ->assertRedirect(route('admin.courses.index'));

        $this->assertDatabaseMissing('courses', ['id' => $courseA->id]);
    }
}
