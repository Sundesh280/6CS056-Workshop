<?php

namespace Tests\Feature;

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_students_list_displays_empty_state_and_records(): void
    {
        $this->get('/students')
            ->assertOk()
            ->assertSee('No students found.');

        $student = Student::create([
            'name' => 'Alice Smith',
            'email' => 'alice@example.com',
            'phone' => '1234567890',
        ]);

        $this->get('/students')
            ->assertOk()
            ->assertSee($student->name)
            ->assertSee($student->email);
    }

    public function test_student_can_be_created_and_validated(): void
    {
        $this->get('/students/create')
            ->assertOk()
            ->assertSee('Create Student');

        $this->post('/students', [])
            ->assertSessionHasErrors(['name', 'email', 'phone']);

        $response = $this->post('/students', [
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

        $this->get("/students/{$student->id}")
            ->assertOk()
            ->assertSee('Charlie Brown')
            ->assertSee('Not available');

        $this->get('/students/9999')
            ->assertNotFound();

        $this->get("/students/{$student->id}/edit")
            ->assertOk()
            ->assertSee('charlie@example.com');

        // Updating with another student's email fails validation
        $this->put("/students/{$student->id}", [
            'name' => 'Charlie Updated',
            'email' => $other->email,
            'phone' => '5551234',
        ])->assertSessionHasErrors(['email']);

        // Updating while keeping own email succeeds
        $this->put("/students/{$student->id}", [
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
        $student = Student::create([
            'name' => 'Eve Adams',
            'email' => 'eve@example.com',
            'phone' => '5550000',
        ]);

        $this->delete("/students/{$student->id}")
            ->assertRedirect('/students')
            ->assertSessionHas('success', 'Student deleted successfully!');

        $this->assertDatabaseMissing('students', [
            'id' => $student->id,
        ]);
    }
}
