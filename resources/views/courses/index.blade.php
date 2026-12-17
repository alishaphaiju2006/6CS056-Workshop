<x-layouts.app title="Courses">

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Courses</h1>
            <p class="mt-1 text-sm text-gray-500">Manage all available courses.</p>
        </div>

        <a href="{{ route('courses.create') }}"
           class="inline-block rounded-md bg-blue-600 px-5 py-2 text-center text-white hover:bg-blue-700">
            Create Course
        </a>
    </div>

    <div class="mb-6">
        <label for="course-search" class="mb-2 block text-sm font-medium text-gray-700">
            Search Courses
        </label>
        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
            class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
        >
    </div>

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm">
        <table class="w-full text-left text-sm text-gray-700">
            <thead class="bg-gray-100 text-xs uppercase text-gray-600">
                <tr>
                    <th class="px-4 py-3">ID</th>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Duration</th>
                    <th class="px-4 py-3">Fee</th>
                    <th class="px-4 py-3">Difficulty</th>
                    <th class="px-4 py-3">Active</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
            </thead>

            <tbody id="course-results" class="divide-y divide-gray-200">
                @forelse($courses as $course)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">{{ $course->id }}</td>
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>
                        <td class="px-4 py-3">{{ $course->duration_weeks }} weeks</td>
                        <td class="px-4 py-3">Rs. {{ number_format($course->fee, 2) }}</td>
                        <td class="px-4 py-3">{{ $course->difficulty }}</td>
                        <td class="px-4 py-3">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap items-center gap-3">
                                <a class="text-blue-600 hover:underline" href="{{ route('courses.show', $course) }}">View</a>
                                <a class="text-green-600 hover:underline" href="{{ route('courses.edit', $course) }}">Edit</a>
                                <x-delete-form :action="route('courses.destroy', $course)" />
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');

        let searchTimeout;
        let courseController = null;

        async function searchCourses(search) {
            if (courseController) {
                courseController.abort();
            }

            courseController = new AbortController();

            const params = new URLSearchParams({ search });

            try {
                const response = await fetch(
                    `{{ route('courses.search') }}?${params}`,
                    { signal: courseController.signal }
                );

                if (!response.ok) {
                    throw new Error('Failed to fetch courses.');
                }

                const courses = await response.json();

                if (courses.length === 0) {
                    courseResults.innerHTML =
                        '<tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td></tr>';
                    return;
                }

                courseResults.innerHTML = courses.map(buildTableRow).join('');

            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error(error);
                courseResults.innerHTML =
                    '<tr><td colspan="7" class="px-4 py-6 text-center text-red-600">Unable to load courses.</td></tr>';
            }
        }

        function buildTableRow(course) {
            const escapeHTML = value => String(value ?? '').replace(/[&<>"']/g, char => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            })[char]);

            const csrfToken = document.querySelector('meta[name="csrf-token"]')
                ?.getAttribute('content') || '';

            return `
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td class="px-4 py-3">${course.id}</td>
                    <td class="px-4 py-3 font-medium text-gray-900">${escapeHTML(course.name)}</td>
                    <td class="px-4 py-3">${course.duration_weeks} weeks</td>
                    <td class="px-4 py-3">Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td class="px-4 py-3">${escapeHTML(course.difficulty)}</td>
                    <td class="px-4 py-3">${course.is_active ? 'Yes' : 'No'}</td>
                    <td class="px-4 py-3">
                        <div class="flex flex-wrap items-center gap-3">
                            <a class="text-blue-600 hover:underline" href="/courses/${course.id}">View</a>
                            <a class="text-green-600 hover:underline" href="/courses/${course.id}/edit">Edit</a>
                            <form action="/courses/${course.id}" method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${csrfToken}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="text-red-600 hover:underline">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            `;
        }

        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(() => {
                searchCourses(this.value);
            }, 300);
        });
    </script>

</x-layouts.app>
