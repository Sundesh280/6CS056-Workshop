<?php

namespace Tests\Feature;

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_api_lists_students_as_resources(): void
    {
        $student = Student::create([
            'name' => 'Morgan Lee',
            'email' => 'morgan@example.com',
            'phone' => '5551234567',
            'address' => '12 Oak Street',
            'date_of_birth' => '2000-05-14',
        ]);

        $this->getJson('/api/students')
            ->assertOk()
            ->assertJsonPath('data.0.id', $student->id)
            ->assertJsonPath('data.0.name', 'Morgan Lee')
            ->assertJsonPath('data.0.date_of_birth', '2000-05-14');
    }

    public function test_student_api_creates_shows_updates_and_deletes_students(): void
    {
        $created = $this->postJson('/api/students', [
            'name' => 'Taylor Reed',
            'email' => 'taylor@example.com',
            'phone' => '5559876543',
            'address' => '8 Pine Avenue',
            'date_of_birth' => '1998-03-10',
        ])->assertCreated()
            ->assertJsonPath('data.name', 'Taylor Reed')
            ->assertJsonPath('data.date_of_birth', '1998-03-10');

        $studentId = $created->json('data.id');

        $this->assertDatabaseHas('students', [
            'id' => $studentId,
            'email' => 'taylor@example.com',
        ]);

        $this->getJson("/api/students/{$studentId}")
            ->assertOk()
            ->assertJsonPath('data.email', 'taylor@example.com');

        $this->putJson("/api/students/{$studentId}", [
            'name' => 'Taylor Updated',
            'email' => 'taylor@example.com',
            'phone' => '5551112222',
            'address' => '9 Pine Avenue',
            'date_of_birth' => '1998-03-10',
        ])->assertOk()
            ->assertJsonPath('data.name', 'Taylor Updated')
            ->assertJsonPath('data.phone', '5551112222');

        $this->assertDatabaseHas('students', [
            'id' => $studentId,
            'name' => 'Taylor Updated',
        ]);

        $this->deleteJson("/api/students/{$studentId}")
            ->assertNoContent();

        $this->assertDatabaseMissing('students', ['id' => $studentId]);
    }

    public function test_student_api_returns_validation_errors_and_not_found_responses(): void
    {
        Student::create([
            'name' => 'Existing Student',
            'email' => 'existing@example.com',
            'phone' => '5550000000',
        ]);

        $this->postJson('/api/students', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'phone']);

        $this->postJson('/api/students', [
            'name' => 'Duplicate Student',
            'email' => 'existing@example.com',
            'phone' => '5550000001',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['email']);

        $this->getJson('/api/students/9999')->assertNotFound();
    }
}
