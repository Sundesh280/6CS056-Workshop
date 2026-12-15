@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
    <h1>Edit Student</h1>

    @include('partials.errors')

    <form action="{{ route($routePrefix . 'students.update', $student) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name">Name</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $student->name) }}"
            >
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email', $student->email) }}"
            >
        </div>

        <div class="form-group">
            <label for="phone">Phone</label>
            <input
                type="text"
                id="phone"
                name="phone"
                value="{{ old('phone', $student->phone) }}"
                maxlength="10"
                inputmode="numeric"
                pattern="[0-9]{1,10}"
                oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10)"
            >
        </div>

        <div class="form-group">
            <label for="address">Address</label>
            <textarea
                id="address"
                name="address"
            >{{ old('address', $student->address) }}</textarea>
        </div>

        <div class="form-group">
            <label for="date_of_birth">Date of Birth</label>
            <input
                type="date"
                id="date_of_birth"
                name="date_of_birth"
                value="{{ old('date_of_birth', $student->date_of_birth?->format('Y-m-d')) }}"
            >
        </div>

        <div class="form-actions">
            <button class="btn btn-primary" type="submit">Update Student</button>
            <a class="btn btn-secondary" href="{{ route($routePrefix . 'students.index') }}">Back to Students</a>
        </div>
    </form>
@endsection
