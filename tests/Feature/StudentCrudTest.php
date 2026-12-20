<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_students_list_view_loads_empty_and_data_endpoint_returns_records(): void
    {
        $user = User::factory()->create();

        $student = Student::create([
            'name' => 'Alice Smith',
            'email' => 'alice@example.com',
            'phone' => '1234567890',
        ]);

        $this->actingAs($user)->get('/students')
            ->assertOk()
            ->assertDontSee($student->name)
            ->assertDontSee($student->email);

        $this->actingAs($user)->getJson('/students/data?page=1')
            ->assertOk()
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 1)
            ->assertJsonPath('students.0.name', $student->name)
            ->assertJsonPath('students.0.email', $student->email);
    }

    public function test_students_data_endpoint_paginates_and_searches(): void
    {
        $user = User::factory()->create();

        foreach (range(1, 7) as $i) {
            Student::create([
                'name' => $i === 7 ? 'John Doe' : "Student {$i}",
                'email' => ($i === 7 ? 'john' : "student{$i}") . '@example.com',
                'phone' => '1234567890',
            ]);
        }

        $this->actingAs($user)->getJson('/students/data?page=1')
            ->assertOk()
            ->assertJsonCount(3, 'students')
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 3);

        $this->actingAs($user)->getJson('/students/data?page=3')
            ->assertOk()
            ->assertJsonCount(1, 'students')
            ->assertJsonPath('current_page', 3);

        $this->actingAs($user)->getJson('/students/data?search=john&page=1')
            ->assertOk()
            ->assertJsonCount(1, 'students')
            ->assertJsonPath('students.0.name', 'John Doe')
            ->assertJsonPath('last_page', 1);

        $this->actingAs($user)->getJson('/students/data?search=zzzz&page=1')
            ->assertOk()
            ->assertJsonCount(0, 'students');
    }

    public function test_student_can_be_created_and_validated(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/students/create')
            ->assertOk()
            ->assertSee('Create Student');

        $this->actingAs($user)->post('/students', [])
            ->assertSessionHasErrors(['name', 'email', 'phone']);

        $this->actingAs($user)->post('/students', [
            'name' => 'Student123',
            'email' => 'student@example.com',
            'phone' => '9876543210',
        ])->assertSessionHasErrors(['name']);

        $this->actingAs($user)->post('/students', [
            'name' => 'Numeric Email Student',
            'email' => '1234@gmail.com',
            'phone' => '9876543210',
        ])->assertSessionHasErrors(['email']);

        $response = $this->actingAs($user)->post('/students', [
            'name' => 'Bob Jones',
            'email' => 'bob@example.com',
            'phone' => '9876543210',
            'address' => '123 Main St',
            'date_of_birth' => '2002-05-14',
        ]);

        $response->assertRedirect('/students')
            ->assertSessionHas('success', 'Student Bob Jones created successfully!');

        $this->assertDatabaseHas('students', [
            'email' => 'bob@example.com',
            'name' => 'Bob Jones',
        ]);
    }

    public function test_student_detail_and_edit_update_work_with_unique_email_rule(): void
    {
        $user = User::factory()->create();
        $student = Student::create([
            'name' => 'Charlie Brown',
            'email' => 'charlie@example.com',
            'phone' => '5551234',
        ]);

        $other = Student::create([
            'name' => 'Dana White',
            'email' => 'dana@example.com',
            'phone' => '5555678',
        ]);

        $this->actingAs($user)->get("/students/{$student->id}")
            ->assertOk()
            ->assertSee('Charlie Brown')
            ->assertSee('Not available');

        $this->actingAs($user)->get('/students/9999')
            ->assertNotFound();

        $this->actingAs($user)->get("/students/{$student->id}/edit")
            ->assertOk()
            ->assertSee('charlie@example.com');

        // Updating with another student's email fails validation
        $this->actingAs($user)->put("/students/{$student->id}", [
            'name' => 'Charlie123',
            'email' => 'charlie@example.com',
            'phone' => '5551234',
        ])->assertSessionHasErrors(['name']);

        $this->actingAs($user)->put("/students/{$student->id}", [
            'name' => 'Charlie Updated',
            'email' => $other->email,
            'phone' => '5551234',
        ])->assertSessionHasErrors(['email']);

        // Updating while keeping own email succeeds
        $this->actingAs($user)->put("/students/{$student->id}", [
            'name' => 'Charlie Updated',
            'email' => 'charlie@example.com',
            'phone' => '5559999',
            'address' => '456 Oak Ave',
            'date_of_birth' => '2001-01-10',
        ])->assertRedirect("/students/{$student->id}")
            ->assertSessionHas('success', 'Student updated successfully!');

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'name' => 'Charlie Updated',
            'phone' => '5559999',
        ]);
    }

    public function test_student_can_be_deleted(): void
    {
        $user = User::factory()->create();
        $student = Student::create([
            'name' => 'Eve Adams',
            'email' => 'eve@example.com',
            'phone' => '5550000',
        ]);

        $this->actingAs($user)->delete("/students/{$student->id}")
            ->assertRedirect('/students')
            ->assertSessionHas('success', 'Student deleted successfully!');

        $this->assertDatabaseMissing('students', [
            'id' => $student->id,
        ]);
    }

    public function test_students_are_shared_across_users_and_admin(): void
    {
        $firstUser = User::factory()->create();
        $secondUser = User::factory()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($firstUser)->post('/students', [
            'name' => 'Shared Student',
            'email' => 'shared@example.com',
            'phone' => '1234567890',
        ])->assertRedirect('/students');

        $student = Student::where('email', 'shared@example.com')->firstOrFail();

        $this->actingAs($secondUser)->get('/students')
            ->assertOk()
            ->assertSee('Shared Student');

        $this->actingAs($secondUser)->get("/students/{$student->id}")
            ->assertOk()
            ->assertSee('shared@example.com');

        $this->actingAs($admin)->put("/students/{$student->id}", [
            'name' => 'Admin Updated Student',
            'email' => 'shared@example.com',
            'phone' => '0987654321',
        ])->assertRedirect("/students/{$student->id}");

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'name' => 'Admin Updated Student',
        ]);

        $this->actingAs($admin)->delete("/students/{$student->id}")
            ->assertRedirect('/students');

        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }
}
