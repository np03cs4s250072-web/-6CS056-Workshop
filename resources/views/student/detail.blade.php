<x-layouts.app title="Student Details">
    <h1 class="text-2xl font-bold text-gray-900">Student Details</h1>
    <p class="mt-1 mb-6 text-sm text-gray-500">Full information about this student.</p>

    <div class="rounded-lg border border-gray-200 bg-white shadow-sm p-4 sm:p-6">
        <dl class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div class="md:col-span-2">
                <dt class="text-sm text-gray-500">Name</dt>
                <dd class="mt-1 text-xl font-semibold break-words text-gray-900">{{ $student->name }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">ID</dt>
                <dd class="mt-1 font-medium break-words text-gray-900">{{ $student->id }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Email</dt>
                <dd class="mt-1 font-medium break-words text-gray-900">{{ $student->email }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Phone</dt>
                <dd class="mt-1 font-medium break-words text-gray-900">{{ $student->phone }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Date of Birth</dt>
                <dd class="mt-1 font-medium break-words text-gray-900">{{ $student->date_of_birth?->format('d M Y') }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Age</dt>
                <dd class="mt-1 font-medium break-words text-gray-900">{{ $student->age ?? 'Not available' }}</dd>
            </div>
            <div class="md:col-span-2">
                <dt class="text-sm text-gray-500">Address</dt>
                <dd class="mt-1 font-medium break-words text-gray-900">{{ $student->address }}</dd>
            </div>
        </dl>

        <div class="mt-6 flex flex-col gap-3 border-t border-gray-200 pt-6 sm:flex-row">
            <x-button :href="route('students.edit', $student)">Edit Student</x-button>
            <x-button variant="secondary" :href="route('students.index')">Back to Students</x-button>
        </div>
    </div>
</x-layouts.app>
