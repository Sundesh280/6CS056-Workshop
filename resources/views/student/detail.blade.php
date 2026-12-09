@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
    <h1>Student Details</h1>

    <div class="detail-list">
        <div class="detail-row">
            <span class="detail-label">ID</span>
            <span>{{ $student->id }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Name</span>
            <span>{{ $student->name }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Email</span>
            <span>{{ $student->email }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Phone</span>
            <span>{{ $student->phone }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Address</span>
            <span>{{ $student->address ?? 'Not available' }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Date of Birth</span>
            <span>{{ $student->date_of_birth?->format('d M Y') ?? 'Not available' }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Age</span>
            <span>{{ $student->age ?? 'Not available' }}</span>
        </div>
    </div>

    <div class="form-actions">
        <a class="btn btn-primary" href="{{ route($routePrefix . 'students.edit', $student) }}">Edit Student</a>
        <a class="btn btn-secondary" href="{{ route($routePrefix . 'students.index') }}">Back to Students</a>
    </div>
@endsection
