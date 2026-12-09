@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="page-header">
        <h1>Courses</h1>
        <a class="btn btn-primary" href="{{ route($routePrefix . 'courses.create') }}">Create Course</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }}</td>
                    <td>{{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>
                        <span class="badge {{ $course->is_active ? 'badge-yes' : 'badge-no' }}">
                            {{ $course->is_active ? 'Yes' : 'No' }}
                        </span>
                    </td>
                    <td>
                        <div class="actions">
                            <a class="btn btn-secondary btn-sm" href="{{ route($routePrefix . 'courses.show', $course) }}">View</a>
                            <a class="btn btn-secondary btn-sm" href="{{ route($routePrefix . 'courses.edit', $course) }}">Edit</a>

                            <form
                                action="{{ route($routePrefix . 'courses.destroy', $course) }}"
                                method="POST"
                                style="display:inline"
                            >
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" type="submit">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
