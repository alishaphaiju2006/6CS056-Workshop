<x-layouts.app title="Students">

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Students</h1>
            <p class="mt-1 text-sm text-gray-500">Manage all registered students.</p>
        </div>

        <a href="{{ route('students.create') }}"
           class="inline-block rounded-md bg-blue-600 px-5 py-2 text-center text-white hover:bg-blue-700">
            Create Student
        </a>
    </div>

    <div class="mb-6">
        <label for="student-search" class="mb-2 block text-sm font-medium text-gray-700">
            Search Students
        </label>

        <input
            type="text"
            id="student-search"
            placeholder="Search students by name, email or phone..."
            class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
        >
    </div>

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm">
        <table class="w-full text-left text-sm text-gray-700">
            <thead class="bg-gray-100 text-xs uppercase text-gray-600">
                <tr>
                    <th class="px-4 py-3">ID</th>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Phone</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
            </thead>

            <tbody id="student-table-body" class="divide-y divide-gray-200">
                <tr>
                    <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                        Loading students...
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
        <button id="student-previous" type="button" disabled
                class="rounded-md bg-gray-200 px-4 py-2 text-gray-700 hover:bg-gray-300 disabled:cursor-not-allowed disabled:opacity-50">
            Previous
        </button>

        <span id="student-page" class="text-sm text-gray-600">Page 1</span>

        <button id="student-next" type="button" disabled
                class="rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50">
            Next
        </button>
    </div>

    <p id="student-error" class="mt-3 text-sm text-red-600"></p>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimer = null;

        const studentSearchUrl = @json(route('students.data'));
        const studentBaseUrl = @json(url('/students'));

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, function (char) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[char];
            });
        }

        async function loadStudents(page = 1) {
            if (studentController) {
                studentController.abort();
            }

            studentController = new AbortController();

            const search = document.getElementById('student-search').value;
            const tableBody = document.getElementById('student-table-body');
            const errorMessage = document.getElementById('student-error');

            errorMessage.textContent = '';
            tableBody.innerHTML = `
                <tr>
                    <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                        Loading students...
                    </td>
                </tr>
            `;

            try {
                const response = await fetch(
                    `${studentSearchUrl}?search=${encodeURIComponent(search)}&page=${page}`,
                    { signal: studentController.signal }
                );

                if (!response.ok) {
                    throw new Error('Failed to load students.');
                }

                const data = await response.json();

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;

                renderStudents(data.students);
                updateStudentPagination();

            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                tableBody.innerHTML = '';
                errorMessage.textContent = 'Unable to load students. Please try again.';
            }
        }

        function renderStudents(students) {
            const tableBody = document.getElementById('student-table-body');

            if (!students.length) {
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                            No students found.
                        </td>
                    </tr>
                `;
                return;
            }

            tableBody.innerHTML = students.map(student => `
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td class="px-4 py-3">${escapeHtml(student.id)}</td>
                    <td class="px-4 py-3 font-medium text-gray-900">${escapeHtml(student.name)}</td>
                    <td class="px-4 py-3">${escapeHtml(student.email)}</td>
                    <td class="px-4 py-3">${escapeHtml(student.phone)}</td>
                    <td class="px-4 py-3">
                        <div class="flex flex-wrap items-center gap-3">
                            <a class="text-blue-600 hover:underline"
                               href="${studentBaseUrl}/${encodeURIComponent(student.id)}">View</a>

                            <a class="text-green-600 hover:underline"
                               href="${studentBaseUrl}/${encodeURIComponent(student.id)}/edit">Edit</a>

                            <form action="${studentBaseUrl}/${encodeURIComponent(student.id)}"
                                  method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this student?')">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="text-red-600 hover:underline">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            `).join('');
        }

        function updateStudentPagination() {
            document.getElementById('student-page').textContent =
                `Page ${currentStudentPage} of ${lastStudentPage}`;

            document.getElementById('student-previous').disabled =
                currentStudentPage <= 1;

            document.getElementById('student-next').disabled =
                currentStudentPage >= lastStudentPage;
        }

        document.getElementById('student-previous').addEventListener('click', () => {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        document.getElementById('student-next').addEventListener('click', () => {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        document.getElementById('student-search').addEventListener('input', () => {
            clearTimeout(studentSearchTimer);

            studentSearchTimer = setTimeout(() => {
                loadStudents(1);
            }, 300);
        });

        document.addEventListener('DOMContentLoaded', () => {
            loadStudents(1);
        });
    </script>

</x-layouts.app>
