<x-layouts.app title="Student Details">

    <div class="mx-auto max-w-3xl rounded-lg border border-gray-200 bg-white p-6 shadow-sm">

        <h1 class="mb-6 text-3xl font-bold text-gray-900">Student Details</h1>

        <div class="space-y-4">
            <p class="text-gray-700"><strong>ID:</strong> {{ $student->id }}</p>
            <p class="text-gray-700"><strong>Name:</strong> {{ $student->name }}</p>
            <p class="text-gray-700"><strong>Email:</strong> {{ $student->email }}</p>
            <p class="text-gray-700"><strong>Phone:</strong> {{ $student->phone }}</p>
            <p class="text-gray-700"><strong>Address:</strong> {{ $student->address ?: 'Not available' }}</p>
            <p class="text-gray-700">
                <strong>Date of Birth:</strong>
                {{ $student->date_of_birth?->format('d M Y') ?? 'Not available' }}
            </p>
            <p class="text-gray-700">
                <strong>Age:</strong> {{ $student->age ?? 'Not available' }}
            </p>
        </div>

        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('students.edit', $student) }}"
               class="rounded-md bg-blue-600 px-5 py-2 text-white hover:bg-blue-700">
                Edit Student
            </a>

            <a href="{{ route('students.index') }}"
               class="rounded-md bg-gray-200 px-5 py-2 text-gray-700 hover:bg-gray-300">
                Back to Students
            </a>
        </div>

    </div>

</x-layouts.app>
