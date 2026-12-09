@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
    <h1>Edit Course</h1>

    @include('partials.errors')

    <form action="{{ route($routePrefix . 'courses.update', $course) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name">Name</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $course->name) }}"
            >
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea
                id="description"
                name="description"
            >{{ old('description', $course->description) }}</textarea>
        </div>

        <div class="form-group">
            <label for="duration">Duration</label>
            <input
                type="text"
                id="duration"
                name="duration"
                value="{{ old('duration', $course->duration) }}"
            >
        </div>

        <div class="form-group">
            <label for="fee">Fee</label>
            <input
                type="number"
                step="0.01"
                id="fee"
                name="fee"
                value="{{ old('fee', $course->fee) }}"
            >
        </div>

        <div class="form-group">
            <label for="difficulty">Difficulty</label>
            <select id="difficulty" name="difficulty">
                @foreach(['Easy', 'Medium', 'Hard'] as $level)
                    <option
                        value="{{ $level }}"
                        {{ old('difficulty', $course->difficulty ?? '') === $level ? 'selected' : '' }}
                    >
                        {{ $level }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="checkbox-group">
            <input type="hidden" name="is_active" value="0">
            <input
                type="checkbox"
                id="is_active"
                name="is_active"
                value="1"
                {{ old('is_active', $course->is_active ?? true) ? 'checked' : '' }}
            >
            <label for="is_active">Active</label>
        </div>

        <div class="form-actions">
            <button class="btn btn-primary" type="submit">Update Course</button>
            <a class="btn btn-secondary" href="{{ route($routePrefix . 'courses.index') }}">Back to Courses</a>
        </div>
    </form>
@endsection
