@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
    <div class="mx-auto max-w-2xl rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Edit Course</h1>
            <p class="mt-1 text-sm text-gray-500">Update the details for this course.</p>
        </div>

        @include('partials.errors')

        <form action="{{ route($routePrefix . 'courses.update', $course) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <x-form-input name="name" label="Name" :value="$course->name" />

            <x-form-textarea name="description" label="Description" :value="$course->description" />

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <x-form-input name="duration" label="Duration" :value="$course->duration" />
                <x-form-input name="fee" label="Fee" type="number" step="0.01" :value="$course->fee" />
            </div>

            <x-form-select
                name="difficulty"
                label="Difficulty"
                :options="['Easy', 'Medium', 'Hard']"
                :selected="$course->difficulty ?? ''"
            />

            <div class="flex items-center gap-2.5 pt-1">
                <input type="hidden" name="is_active" value="0">
                <input
                    type="checkbox"
                    id="is_active"
                    name="is_active"
                    value="1"
                    class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-2 focus:ring-blue-500"
                    {{ old('is_active', $course->is_active ?? true) ? 'checked' : '' }}
                >
                <label for="is_active" class="text-sm font-medium text-gray-700">Active</label>
            </div>

            <div class="flex flex-wrap items-center gap-3 pt-2">
                <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 cursor-pointer"
                >
                    Update Course
                </button>
                <a
                    href="{{ route($routePrefix . 'courses.index') }}"
                    class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                >
                    Back to Courses
                </a>
            </div>
        </form>
    </div>
@endsection
