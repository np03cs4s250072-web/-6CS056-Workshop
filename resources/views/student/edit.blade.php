<x-layouts.app title="Edit Student">
    <div class="mx-auto w-full md:max-w-2xl">
        <h1 class="text-2xl font-bold text-gray-900">Edit Student</h1>
        <p class="mt-1 mb-6 text-sm text-gray-500">Update the details of this student.</p>

        <div class="rounded-lg border border-gray-200 bg-white shadow-sm p-4 sm:p-6">
            <form action="{{ route('students.update', $student) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')
                <x-students.form :student="$student" />

                <div class="flex flex-col gap-3 pt-2 sm:flex-row">
                    <x-button type="submit">Update Student</x-button>
                    <x-button variant="secondary" :href="route('students.show', $student)">Cancel</x-button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
