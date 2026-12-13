<x-layouts.app title="Students">

    <h1>Students</h1>

    <a href="{{ route('students.create') }}" class="btn">
        Create Student
    </a>

    <div>
        <input
            type="text"
            id="student-search"
            placeholder="Search students by name, email or phone..."
        >
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="student-table-body">
            <tr>
                <td colspan="5">Loading students...</td>
            </tr>
        </tbody>
    </table>

    <div>
        <button id="student-previous" type="button" disabled>
            Previous
        </button>

        <span id="student-page">Page 1</span>

        <button id="student-next" type="button" disabled>
            Next
        </button>
    </div>

    <p id="student-error"></p>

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
            tableBody.innerHTML = '<tr><td colspan="5">Loading students...</td></tr>';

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
                tableBody.innerHTML =
                    '<tr><td colspan="5">No students found.</td></tr>';
                return;
            }

            tableBody.innerHTML = students.map(student => `
                <tr>
                    <td>${escapeHtml(student.id)}</td>
                    <td>${escapeHtml(student.name)}</td>
                    <td>${escapeHtml(student.email)}</td>
                    <td>${escapeHtml(student.phone)}</td>
                    <td>
                        <a href="${studentBaseUrl}/${encodeURIComponent(student.id)}">View</a>

                        <a href="${studentBaseUrl}/${encodeURIComponent(student.id)}/edit">Edit</a>

                        <form action="${studentBaseUrl}/${encodeURIComponent(student.id)}"
                              method="POST"
                              style="display:inline;">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit">Delete</button>
                        </form>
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
