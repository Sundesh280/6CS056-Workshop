@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <div class="page-header">
        <h1>Students</h1>
        <a class="btn btn-primary" href="{{ route($routePrefix . 'students.create') }}">Create Student</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Age</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($students as $student)
                <tr>
                    <td>{{ $student->id }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->phone }}</td>
                    <td>{{ $student->age ?? 'N/A' }}</td>
                    <td>
                        <div class="actions">
                            <a class="btn btn-secondary btn-sm" href="{{ route($routePrefix . 'students.show', $student) }}">View</a>
                            <a class="btn btn-secondary btn-sm" href="{{ route($routePrefix . 'students.edit', $student) }}">Edit</a>

                            <form
                                action="{{ route($routePrefix . 'students.destroy', $student) }}"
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
                    <td colspan="6">No students found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
