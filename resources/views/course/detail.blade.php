@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
    <h1>Course Details</h1>

    <div class="detail-list">
        <div class="detail-row">
            <span class="detail-label">ID</span>
            <span>{{ $course->id }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Name</span>
            <span>{{ $course->name }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Description</span>
            <span>{{ $course->description ?? 'Not available' }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Duration</span>
            <span>{{ $course->duration }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Fee</span>
            <span>{{ number_format($course->fee, 2) }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Difficulty</span>
            <span>{{ $course->difficulty }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Active</span>
            <span>
                <span class="badge {{ $course->is_active ? 'badge-yes' : 'badge-no' }}">
                    {{ $course->is_active ? 'Yes' : 'No' }}
                </span>
            </span>
        </div>
    </div>

    <div class="form-actions">
        <a class="btn btn-primary" href="{{ route($routePrefix . 'courses.edit', $course) }}">Edit Course</a>
        <a class="btn btn-secondary" href="{{ route($routePrefix . 'courses.index') }}">Back to Courses</a>
    </div>
@endsection
