<x-layouts.app title="Course Details">

    <div class="mx-auto max-w-3xl rounded-lg border border-gray-200 bg-white p-6 shadow-sm">

        <h1 class="mb-6 text-3xl font-bold text-gray-900">Course Details</h1>

        <div class="space-y-4">
            <p class="text-gray-700"><strong>ID:</strong> {{ $course->id }}</p>
            <p class="text-gray-700"><strong>Name:</strong> {{ $course->name }}</p>
            <p class="text-gray-700"><strong>Description:</strong> {{ $course->description ?: 'No description available' }}</p>
            <p class="text-gray-700"><strong>Duration:</strong> {{ $course->duration_weeks }} weeks</p>
            <p class="text-gray-700"><strong>Fee:</strong> Rs. {{ number_format($course->fee, 2) }}</p>
            <p class="text-gray-700"><strong>Difficulty:</strong> {{ $course->difficulty }}</p>
            <p class="text-gray-700">
                <strong>Active:</strong>
                <span class="{{ $course->is_active ? 'text-green-600' : 'text-red-600' }}">
                    {{ $course->is_active ? 'Yes' : 'No' }}
                </span>
            </p>
        </div>

        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('courses.edit', $course) }}"
               class="rounded-md bg-blue-600 px-5 py-2 text-white hover:bg-blue-700">
                Edit Course
            </a>

            <a href="{{ route('courses.index') }}"
               class="rounded-md bg-gray-200 px-5 py-2 text-gray-700 hover:bg-gray-300">
                Back to Courses
            </a>
        </div>

    </div>

</x-layouts.app>
