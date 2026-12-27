@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
    <div class="mx-auto max-w-3xl rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
        <div class="mb-6 border-b border-gray-200 pb-4">
            <h1 class="text-2xl font-bold text-gray-900">Student Details</h1>
            <p class="mt-1 text-sm text-gray-500">Profile information for this registered student.</p>
        </div>

        <dl class="grid grid-cols-1 gap-6 sm:grid-cols-2">
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500">ID</dt>
                <dd class="mt-1 text-base font-medium text-gray-900">{{ $student->id }}</dd>
            </div>

            <div>
                <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500">Name</dt>
                <dd class="mt-1 text-base font-medium text-gray-900">{{ $student->name }}</dd>
            </div>

            <div>
                <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500">Email</dt>
                <dd class="mt-1 text-base font-medium text-gray-900">{{ $student->email }}</dd>
            </div>

            <div>
                <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500">Phone</dt>
                <dd class="mt-1 text-base font-medium text-gray-900">{{ $student->phone }}</dd>
            </div>

            <div class="sm:col-span-2">
                <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500">Address</dt>
                <dd class="mt-1 text-base text-gray-800">{{ $student->address ?? 'Not available' }}</dd>
            </div>

            <div>
                <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500">Date of Birth</dt>
                <dd class="mt-1 text-base font-medium text-gray-900">{{ $student->date_of_birth?->format('d M Y') ?? 'Not available' }}</dd>
            </div>

            <div>
                <dt class="text-xs font-semibold uppercase tracking-wider text-gray-500">Age</dt>
                <dd class="mt-1 text-base font-medium text-gray-900">{{ $student->age ?? 'Not available' }}</dd>
            </div>
        </dl>

        <div class="mt-8 flex flex-wrap items-center gap-3 border-t border-gray-200 pt-6">
            <a
                href="{{ route($routePrefix . 'students.edit', $student) }}"
                class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
            >
                Edit Student
            </a>
            <a
                href="{{ route($routePrefix . 'students.index') }}"
                class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
            >
                Back to Students
            </a>
        </div>
    </div>
@endsection
