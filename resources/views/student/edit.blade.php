@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
    <div class="mx-auto max-w-2xl rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Edit Student</h1>
            <p class="mt-1 text-sm text-gray-500">Update the student's profile information.</p>
        </div>

        @include('partials.errors')

        <form action="{{ route($routePrefix . 'students.update', $student) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <x-form-input name="name" label="Name" :value="$student->name" />

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <x-form-input name="email" label="Email" type="email" :value="$student->email" />
                <x-form-input
                    name="phone"
                    label="Phone"
                    :value="$student->phone"
                    maxlength="10"
                    inputmode="numeric"
                    pattern="[0-9]{1,10}"
                    oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10)"
                />
            </div>

            <x-form-textarea name="address" label="Address" :value="$student->address" />

            <x-form-input
                name="date_of_birth"
                label="Date of Birth"
                type="date"
                :value="$student->date_of_birth?->format('Y-m-d')"
            />

            <div class="flex flex-wrap items-center gap-3 pt-2">
                <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 cursor-pointer"
                >
                    Update Student
                </button>
                <a
                    href="{{ route($routePrefix . 'students.index') }}"
                    class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                >
                    Back to Students
                </a>
            </div>
        </form>
    </div>
@endsection
