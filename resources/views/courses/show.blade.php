<x-layouts.app title="Course Details">
    <h1 class="text-2xl font-bold text-gray-900">Course Details</h1>
    <p class="mt-1 mb-6 text-sm text-gray-500">Full information about this course.</p>

    <div class="rounded-lg border border-gray-200 bg-white shadow-sm p-4 sm:p-6">
        <dl class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div class="md:col-span-2">
                <dt class="text-sm text-gray-500">Name</dt>
                <dd class="mt-1 text-xl font-semibold break-words text-gray-900">{{ $course->name }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">ID</dt>
                <dd class="mt-1 font-medium break-words text-gray-900">{{ $course->id }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Owner</dt>
                <dd class="mt-1 font-medium break-words text-gray-900">{{ $course->user?->name ?? 'User #'.$course->user_id }} (ID: {{ $course->user_id }})</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Duration</dt>
                <dd class="mt-1 font-medium break-words text-gray-900">{{ $course->duration }} weeks</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Fee</dt>
                <dd class="mt-1 font-medium break-words text-gray-900">{{ number_format((float) $course->fee, 2) }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Difficulty</dt>
                <dd class="mt-1 font-medium break-words text-gray-900">{{ $course->difficulty }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Active</dt>
                <dd class="mt-1 font-medium break-words text-gray-900">{{ $course->is_active ? 'Yes' : 'No' }}</dd>
            </div>
            <div class="md:col-span-2">
                <dt class="text-sm text-gray-500">Description</dt>
                <dd class="mt-1 font-medium break-words text-gray-900">{{ $course->description ?: 'N/A' }}</dd>
            </div>
        </dl>

        <div class="mt-6 flex flex-col gap-3 border-t border-gray-200 pt-6 sm:flex-row">
            <x-button :href="route('courses.edit', $course)">Edit Course</x-button>
            <x-delete-form :action="route('courses.destroy', $course)" />
            <x-button variant="secondary" :href="route('courses.index')">Back to Courses</x-button>
        </div>
    </div>
</x-layouts.app>
