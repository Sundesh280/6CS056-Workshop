@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Courses</h1>
            <p class="mt-1 text-sm text-gray-500">Browse, search, and manage all training courses.</p>
        </div>

        <a
            href="{{ route($routePrefix . 'courses.create') }}"
            class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
        >
            Create Course
        </a>
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 p-4 sm:p-6">
            <label for="course-search" class="mb-1.5 block text-sm font-medium text-gray-700">Search Courses</label>
            <input
                type="search"
                id="course-search"
                placeholder="Search by course name..."
                class="block w-full max-w-md rounded-lg border border-gray-300 bg-white px-3.5 py-2 text-sm text-gray-900 shadow-xs transition placeholder:text-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
            >
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-left text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500">ID</th>
                        <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500">Name</th>
                        <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500">Duration</th>
                        <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500">Fee</th>
                        <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500">Difficulty</th>
                        <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500">Active</th>
                        <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results" class="divide-y divide-gray-200 bg-white">
                    @forelse($courses as $course)
                        <tr class="transition hover:bg-gray-50">
                            <td class="whitespace-nowrap px-4 py-3.5 text-gray-700">{{ $course->id }}</td>
                            <td class="whitespace-nowrap px-4 py-3.5 font-medium text-gray-900">{{ $course->name }}</td>
                            <td class="whitespace-nowrap px-4 py-3.5 text-gray-700">{{ $course->duration }}</td>
                            <td class="whitespace-nowrap px-4 py-3.5 text-gray-700">{{ number_format($course->fee, 2) }}</td>
                            <td class="whitespace-nowrap px-4 py-3.5 text-gray-700">{{ $course->difficulty }}</td>
                            <td class="whitespace-nowrap px-4 py-3.5">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $course->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">
                                    {{ $course->is_active ? 'Yes' : 'No' }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    <a
                                        href="{{ route($routePrefix . 'courses.show', $course) }}"
                                        class="inline-flex items-center rounded-md border border-gray-300 bg-white px-2.5 py-1.5 text-xs font-medium text-gray-700 shadow-xs transition hover:bg-gray-50"
                                    >
                                        View
                                    </a>
                                    <a
                                        href="{{ route($routePrefix . 'courses.edit', $course) }}"
                                        class="inline-flex items-center rounded-md border border-gray-300 bg-white px-2.5 py-1.5 text-xs font-medium text-gray-700 shadow-xs transition hover:bg-gray-50"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route($routePrefix . 'courses.destroy', $course) }}"
                                        method="POST"
                                        class="inline"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="inline-flex items-center rounded-md bg-red-600 px-2.5 py-1.5 text-xs font-medium text-white shadow-xs transition hover:bg-red-700 cursor-pointer"
                                        >
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-sm text-gray-500">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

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
                            <td colspan="7" class="px-4 py-6 text-center text-sm text-gray-500">No courses found.</td>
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
                        <td colspan="7" class="px-4 py-6 text-center text-sm text-red-600">Failed to load courses. Please try again.</td>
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
                ? '<span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-semibold text-green-800">Yes</span>'
                : '<span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-semibold text-gray-600">No</span>';

            return `
                <tr class="transition hover:bg-gray-50">
                    <td class="whitespace-nowrap px-4 py-3.5 text-gray-700">${escapeHtml(course.id)}</td>
                    <td class="whitespace-nowrap px-4 py-3.5 font-medium text-gray-900">${escapeHtml(course.name)}</td>
                    <td class="whitespace-nowrap px-4 py-3.5 text-gray-700">${escapeHtml(course.duration)}</td>
                    <td class="whitespace-nowrap px-4 py-3.5 text-gray-700">${Number(course.fee).toFixed(2)}</td>
                    <td class="whitespace-nowrap px-4 py-3.5 text-gray-700">${escapeHtml(course.difficulty)}</td>
                    <td class="whitespace-nowrap px-4 py-3.5">${activeBadge}</td>
                    <td class="whitespace-nowrap px-4 py-3.5">
                        <div class="flex flex-wrap items-center gap-2">
                            <a
                                class="inline-flex items-center rounded-md border border-gray-300 bg-white px-2.5 py-1.5 text-xs font-medium text-gray-700 shadow-xs transition hover:bg-gray-50"
                                href="${courseBaseUrl}/${course.id}"
                            >View</a>
                            <a
                                class="inline-flex items-center rounded-md border border-gray-300 bg-white px-2.5 py-1.5 text-xs font-medium text-gray-700 shadow-xs transition hover:bg-gray-50"
                                href="${courseBaseUrl}/${course.id}/edit"
                            >Edit</a>
                            <form
                                action="${courseBaseUrl}/${course.id}"
                                method="POST"
                                class="inline"
                                onsubmit="return confirm('Are you sure you want to delete this record?')"
                            >
                                <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button
                                    class="inline-flex items-center rounded-md bg-red-600 px-2.5 py-1.5 text-xs font-medium text-white shadow-xs transition hover:bg-red-700 cursor-pointer"
                                    type="submit"
                                >Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            `;
        }
    </script>
@endsection
