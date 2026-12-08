<?php

namespace Tests\Feature;

use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_course_api_lists_courses_as_resources(): void
    {
        $course = Course::create([
            'name' => 'Laravel Fundamentals',
            'description' => 'An introduction to Laravel',
            'duration' => '6 weeks',
            'fee' => 299.50,
            'difficulty' => 'Easy',
            'is_active' => true,
        ]);

        $this->getJson('/api/courses')
            ->assertOk()
            ->assertJsonPath('data.0.id', $course->id)
            ->assertJsonPath('data.0.name', 'Laravel Fundamentals')
            ->assertJsonPath('data.0.is_active', true);
    }

    public function test_course_api_creates_shows_updates_and_deletes_courses(): void
    {
        $created = $this->postJson('/api/courses', [
            'name' => 'API Design',
            'description' => 'REST API fundamentals',
            'duration' => '8 weeks',
            'fee' => 450,
            'difficulty' => 'Medium',
            'is_active' => true,
        ])->assertCreated()
            ->assertJsonPath('data.name', 'API Design')
            ->assertJsonPath('data.is_active', true);

        $courseId = $created->json('data.id');

        $this->assertDatabaseHas('courses', [
            'id' => $courseId,
            'name' => 'API Design',
        ]);

        $this->getJson("/api/courses/{$courseId}")
            ->assertOk()
            ->assertJsonPath('data.fee', '450.00');

        $this->putJson("/api/courses/{$courseId}", [
            'name' => 'Advanced API Design',
            'description' => 'REST API design and testing',
            'duration' => '10 weeks',
            'fee' => 550,
            'difficulty' => 'Hard',
            'is_active' => false,
        ])->assertOk()
            ->assertJsonPath('data.name', 'Advanced API Design')
            ->assertJsonPath('data.is_active', false);

        $this->assertDatabaseHas('courses', [
            'id' => $courseId,
            'name' => 'Advanced API Design',
        ]);

        $this->deleteJson("/api/courses/{$courseId}")
            ->assertNoContent();

        $this->assertDatabaseMissing('courses', ['id' => $courseId]);
    }

    public function test_course_api_returns_validation_errors_and_not_found_responses(): void
    {
        $this->postJson('/api/courses', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'duration', 'fee', 'difficulty']);

        $this->postJson('/api/courses', [
            'name' => 'Invalid Fee',
            'duration' => '1 week',
            'fee' => -1,
            'difficulty' => 'Easy',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['fee']);

        $this->getJson('/api/courses/9999')->assertNotFound();
    }
}
