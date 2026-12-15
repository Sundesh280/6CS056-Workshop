<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        return view('course.list', [
            'courses' => $request->user()->role === 'admin'
                ? Course::latest()->get()
                : $request->user()->courses()->latest()->get(),
        ]);
    }

    public function search(Request $request): JsonResponse
    {
        $search = trim((string) $request->query('search', ''));

        $query = $request->user()->role === 'admin'
            ? Course::query()
            : $request->user()->courses();

        if ($search !== '') {
            $query->where('name', 'like', '%' . $search . '%');
        }

        return response()->json($query->latest()->get());
    }

    public function create(): View
    {
        return view('course.create');
    }

    public function store(StoreCourseRequest $request): RedirectResponse
    {
        $course = $request->user()->courses()->create($request->validated());

        return redirect()
            ->route($this->resourceRoute('courses.index'))
            ->with('success', "Course {$course->name} created successfully!");
    }

    public function show(Course $course): View
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', ['course' => $course]);
    }

    public function edit(Course $course): View
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', ['course' => $course]);
    }

    public function update(UpdateCourseRequest $request, Course $course): RedirectResponse
    {
        Gate::authorize('manage-course', $course);

        $course->update($request->validated());

        return redirect()
            ->route($this->resourceRoute('courses.show'), $course)
            ->with('success', 'Course updated successfully!');
    }

    public function destroy(Course $course): RedirectResponse
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()
            ->route($this->resourceRoute('courses.index'))
            ->with('success', 'Course deleted successfully!');
    }
}
