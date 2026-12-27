@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
    <div class="mx-auto max-w-3xl rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
        <div class="mb-6 border-b border-gray-200 pb-4">
            <h1 class="text-2xl font-bold text-gray-900">Course Details</h1>
            <p class="mt-1 text-sm text-gray-500">Complete information for this training course.</p>
        </div>

        <dl class="grid grid-cols-1 gap-6 sm:grid-cols-2">
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500">ID</dt>
                <dd class="mt-1 text-base font-medium text-gray-900">{{ $course->id }}</dd>
            </div>

            <div>
                <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500">Name</dt>
                <dd class="mt-1 text-base font-medium text-gray-900">{{ $course->name }}</dd>
            </div>

            <div class="sm:col-span-2">
                <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500">Description</dt>
                <dd class="mt-1 text-base text-gray-800">{{ $course->description ?? 'Not available' }}</dd>
            </div>

            <div>
                <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500">Duration</dt>
                <dd class="mt-1 text-base font-medium text-gray-900">{{ $course->duration }}</dd>
            </div>

            <div>
                <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500">Fee</dt>
                <dd class="mt-1 text-base font-medium text-gray-900">{{ number_format($course->fee, 2) }}</dd>
            </div>

            <div>
                <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500">Difficulty</dt>
                <dd class="mt-1 text-base font-medium text-gray-900">{{ $course->difficulty }}</dd>
            </div>

            <div>
                <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500">Active</dt>
                <dd class="mt-1">
                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $course->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">
                        {{ $course->is_active ? 'Yes' : 'No' }}
                    </span>
                </dd>
            </div>
        </dl>

        <div class="mt-8 flex flex-wrap items-center gap-3 border-t border-gray-200 pt-6">
            <a
                href="{{ route($routePrefix . 'courses.edit', $course) }}"
                class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
            >
                Edit Course
            </a>
            <a
                href="{{ route($routePrefix . 'courses.index') }}"
                class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
            >
                Back to Courses
            </a>
        </div>
    </div>
@endsection
