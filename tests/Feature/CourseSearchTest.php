<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseSearchTest extends TestCase
{
    use RefreshDatabase;

    private function makeCourse(User $user, string $name): Course
    {
        return $user->courses()->create([
            'name' => $name,
            'description' => 'Test course',
            'duration' => '4 weeks',
            'fee' => 100,
            'difficulty' => 'Easy',
            'is_active' => true,
        ]);
    }

    public function test_normal_user_only_searches_their_own_courses(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $this->makeCourse($owner, 'Laravel Fundamentals');
        $this->makeCourse($owner, 'Python Basics');
        $this->makeCourse($other, 'Laravel Advanced');

        $this->actingAs($owner)
            ->getJson('/courses/search?search=laravel')
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.name', 'Laravel Fundamentals');

        $this->actingAs($owner)
            ->getJson('/courses/search')
            ->assertOk()
            ->assertJsonCount(2);

        $this->actingAs($owner)
            ->getJson('/courses/search?search=zzzz')
            ->assertOk()
            ->assertJsonCount(0);
    }

    public function test_admin_can_search_all_courses(): void
    {
        $admin = User::factory()->admin()->create();
        $other = User::factory()->create();

        $this->makeCourse($admin, 'Laravel Fundamentals');
        $this->makeCourse($other, 'Laravel Advanced');

        $this->actingAs($admin)
            ->getJson('/courses/search?search=laravel')
            ->assertOk()
            ->assertJsonCount(2);
    }

    public function test_guest_cannot_use_search_endpoints(): void
    {
        $this->getJson('/courses/search?search=laravel')->assertUnauthorized();
        $this->getJson('/students/data?page=1')->assertUnauthorized();
    }
}
