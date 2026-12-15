@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="page-header">
        <h1>Courses</h1>
        <a class="btn btn-primary" href="{{ route($routePrefix . 'courses.create') }}">Create Course</a>
    </div>

    <div class="form-group">
        <label for="course-search">Search Courses</label>
        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
        >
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
        <tbody id="course-results">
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

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const courseSearchUrl = @json(route($routePrefix . 'courses.search'));
        const courseBaseUrl = @json(url($routePrefix === 'admin.' ? '/admin/courses' : '/courses'));

        let searchTimeout;
        let courseController = null;

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        async function searchCourses(search) {
            if (courseController) {
                courseController.abort();
            }

            courseController = new AbortController();

            try {
                const params = new URLSearchParams();
                if (search.trim() !== '') {
                    params.set('search', search.trim());
                }

                const queryString = params.toString();
                const url = queryString ? `${courseSearchUrl}?${queryString}` : courseSearchUrl;

                const response = await fetch(url, {
                    signal: courseController.signal,
                    headers: {
                        'Accept': 'application/json',
                    },
                });

                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const courses = await response.json();

                if (courses.length === 0) {
                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="7">No courses found.</td>
                        </tr>
                    `;
                    return;
                }

                courseResults.innerHTML = courses.map(buildTableRow).join('');
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Failed to search courses:', error);
                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7">Failed to load courses. Please try again.</td>
                    </tr>
                `;
            }
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                searchCourses(this.value);
            }, 300);
        });

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
            const activeBadge = course.is_active
                ? '<span class="badge badge-yes">Yes</span>'
                : '<span class="badge badge-no">No</span>';

            return `
                <tr>
                    <td>${escapeHtml(course.id)}</td>
                    <td>${escapeHtml(course.name)}</td>
                    <td>${escapeHtml(course.duration)}</td>
                    <td>${Number(course.fee).toFixed(2)}</td>
                    <td>${escapeHtml(course.difficulty)}</td>
                    <td>${activeBadge}</td>
                    <td>
                        <div class="actions">
                            <a class="btn btn-secondary btn-sm" href="${courseBaseUrl}/${course.id}">View</a>
                            <a class="btn btn-secondary btn-sm" href="${courseBaseUrl}/${course.id}/edit">Edit</a>
                            <form
                                action="${courseBaseUrl}/${course.id}"
                                method="POST"
                                style="display:inline"
                                onsubmit="return confirm('Are you sure you want to delete this record?')"
                            >
                                <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button class="btn btn-danger btn-sm" type="submit">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            `;
        }
    </script>
@endsection
