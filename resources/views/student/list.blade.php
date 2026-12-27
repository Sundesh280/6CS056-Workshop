@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Students</h1>
            <p class="mt-1 text-sm text-gray-500">View, search, and manage registered students.</p>
        </div>

        <a
            href="{{ route($routePrefix . 'students.create') }}"
            class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
        >
            Create Student
        </a>
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 p-4 sm:p-6">
            <label for="student-search" class="mb-1.5 block text-sm font-medium text-gray-700">Search Students</label>
            <input
                type="search"
                id="student-search"
                placeholder="Search students..."
                class="block w-full max-w-md rounded-lg border border-gray-300 bg-white px-3.5 py-2 text-sm text-gray-900 shadow-xs transition placeholder:text-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
            >
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-left text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500">ID</th>
                        <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500">Name</th>
                        <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500">Email</th>
                        <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500">Phone</th>
                        <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500">Age</th>
                        <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-500">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body" class="divide-y divide-gray-200 bg-white">
                    {{-- Students will be loaded using Fetch API --}}
                </tbody>
            </table>
        </div>

        <div id="student-pagination" class="flex flex-wrap items-center justify-between gap-3 border-t border-gray-200 bg-gray-50 px-4 py-3 sm:px-6">
            <button
                type="button"
                id="student-previous"
                class="inline-flex items-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 shadow-xs transition hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50 cursor-pointer"
                disabled
            >
                Previous
            </button>

            <span id="student-page" class="text-sm font-medium text-gray-600">Page 1</span>

            <button
                type="button"
                id="student-next"
                class="inline-flex items-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 shadow-xs transition hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50 cursor-pointer"
                disabled
            >
                Next
            </button>
        </div>
    </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        const studentTableBody = document.querySelector('#student-table-body');
        const studentSearchInput = document.querySelector('#student-search');
        const studentDataUrl = @json(route($routePrefix . 'students.data'));
        const studentBaseUrl = @json(url($routePrefix === 'admin.' ? '/admin/students' : '/students'));

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        async function loadStudents(page = 1) {
            if (studentController) {
                studentController.abort();
            }

            studentController = new AbortController();

            try {
                const search = studentSearchInput.value.trim();
                const params = new URLSearchParams();
                params.set('page', page);

                if (search !== '') {
                    params.set('search', search);
                }

                const url = `${studentDataUrl}?${params.toString()}`;
                const response = await fetch(url, {
                    signal: studentController.signal,
                    headers: {
                        'Accept': 'application/json',
                    },
                });

                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const data = await response.json();

                studentTableBody.innerHTML = renderStudents(data);
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Failed to load students:', error);
                studentTableBody.innerHTML = `
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-sm text-red-600">Failed to load students. Please try again.</td>
                    </tr>
                `;
            }
        }

        function renderStudents(data) {
            let studentTableRows = '';

            if (data.students.length === 0) {
                studentTableRows = `
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-sm text-gray-500">No students found.</td>
                    </tr>
                `;
                return studentTableRows;
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

            data.students.forEach(student => {
                studentTableRows += `
                    <tr class="transition hover:bg-gray-50">
                        <td class="whitespace-nowrap px-4 py-3.5 text-gray-700">${escapeHtml(student.id)}</td>
                        <td class="whitespace-nowrap px-4 py-3.5 font-medium text-gray-900">${escapeHtml(student.name)}</td>
                        <td class="whitespace-nowrap px-4 py-3.5 text-gray-700">${escapeHtml(student.email)}</td>
                        <td class="whitespace-nowrap px-4 py-3.5 text-gray-700">${escapeHtml(student.phone)}</td>
                        <td class="whitespace-nowrap px-4 py-3.5 text-gray-700">${escapeHtml(student.age ?? 'N/A')}</td>
                        <td class="whitespace-nowrap px-4 py-3.5">
                            <div class="flex flex-wrap items-center gap-2">
                                <a
                                    class="inline-flex items-center rounded-md border border-gray-300 bg-white px-2.5 py-1.5 text-xs font-medium text-gray-700 shadow-xs transition hover:bg-gray-50"
                                    href="${studentBaseUrl}/${student.id}"
                                >View</a>
                                <a
                                    class="inline-flex items-center rounded-md border border-gray-300 bg-white px-2.5 py-1.5 text-xs font-medium text-gray-700 shadow-xs transition hover:bg-gray-50"
                                    href="${studentBaseUrl}/${student.id}/edit"
                                >Edit</a>
                                <form
                                    action="${studentBaseUrl}/${student.id}"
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
            });

            return studentTableRows;
        }

        function updateStudentPagination(currentPage, lastPage) {
            const previousButton = document.querySelector('#student-previous');
            const nextButton = document.querySelector('#student-next');
            const pageLabel = document.querySelector('#student-page');

            previousButton.disabled = currentPage <= 1;
            nextButton.disabled = currentPage >= lastPage;
            pageLabel.textContent = `Page ${currentPage} of ${lastPage}`;
        }

        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });

        document.querySelector('#student-next').addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        document.querySelector('#student-previous').addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        studentSearchInput.addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);
            studentSearchTimeout = setTimeout(() => {
                loadStudents(1);
            }, 300);
        });
    </script>
@endsection
