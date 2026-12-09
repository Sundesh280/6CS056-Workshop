<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_courses_list_displays_empty_state_and_records(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/courses')
            ->assertOk()
            ->assertSee('No courses found.')
            ->assertSee('Students')
            ->assertSee('Courses');

        $course = $user->courses()->create([
            'name' => 'Laravel Fundamentals',
            'description' => 'Introductory Laravel course',
            'duration' => '6 weeks',
            'fee' => 299.50,
            'difficulty' => 'Easy',
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->get('/courses')
            ->assertOk()
            ->assertSee($course->name)
            ->assertSee('299.50')
            ->assertSee('Easy')
            ->assertSee('Yes');
    }

    public function test_course_can_be_created_and_validated(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/courses/create')
            ->assertOk()
            ->assertSee('Create Course');

        $this->actingAs($user)->post('/courses', [
            'name' => '',
            'duration' => '',
            'fee' => -5,
            'difficulty' => 'InvalidLevel',
        ])->assertSessionHasErrors(['name', 'duration', 'fee', 'difficulty']);

        $response = $this->actingAs($user)->post('/courses', [
            'name' => 'Web Engineering',
            'description' => 'Full stack web dev',
            'duration' => '12 weeks',
            'fee' => '450.00',
            'difficulty' => 'Medium',
            'is_active' => '1',
        ]);

        $response->assertRedirect('/courses')
            ->assertSessionHas('success', 'Course Web Engineering created successfully!');

        $this->assertDatabaseHas('courses', [
            'name' => 'Web Engineering',
            'difficulty' => 'Medium',
            'is_active' => 1,
            'user_id' => $user->id,
        ]);
    }

    public function test_course_detail_and_edit_update_work(): void
    {
        $user = User::factory()->create();
        $course = $user->courses()->create([
            'name' => 'Database Systems',
            'description' => 'Relational DBs',
            'duration' => '8 weeks',
            'fee' => 199.99,
            'difficulty' => 'Medium',
            'is_active' => true,
        ]);

        $this->actingAs($user)->get("/courses/{$course->id}")
            ->assertOk()
            ->assertSee('Database Systems')
            ->assertSee('199.99');

        $this->actingAs($user)->get('/courses/9999')
            ->assertNotFound();

        $this->actingAs($user)->get("/courses/{$course->id}/edit")
            ->assertOk()
            ->assertSee('Database Systems');

        $this->actingAs($user)->put("/courses/{$course->id}", [
            'name' => 'Advanced Databases',
            'description' => 'Indexing and transactions',
            'duration' => '10 weeks',
            'fee' => '350.00',
            'difficulty' => 'Hard',
            'is_active' => '0',
        ])->assertRedirect("/courses/{$course->id}")
            ->assertSessionHas('success', 'Course updated successfully!');

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Advanced Databases',
            'difficulty' => 'Hard',
            'is_active' => 0,
        ]);
    }

    public function test_course_can_be_deleted(): void
    {
        $user = User::factory()->create();
        $course = $user->courses()->create([
            'name' => 'Temp Course',
            'duration' => '2 weeks',
            'fee' => 50,
            'difficulty' => 'Easy',
            'is_active' => false,
        ]);

        $this->actingAs($user)->delete("/courses/{$course->id}")
            ->assertRedirect('/courses')
            ->assertSessionHas('success', 'Course deleted successfully!');

        $this->assertDatabaseMissing('courses', [
            'id' => $course->id,
        ]);
    }
}
