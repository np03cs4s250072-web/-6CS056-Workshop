<x-layouts.app title="Create Student">
    <div class="mx-auto w-full md:max-w-2xl">
        <h1 class="text-2xl font-bold text-gray-900">Create Student</h1>
        <p class="mt-1 mb-6 text-sm text-gray-500">Enter the details of the new student.</p>

        <div class="rounded-lg border border-gray-200 bg-white shadow-sm p-4 sm:p-6">
            <form action="{{ route('students.store') }}" method="POST" class="space-y-5">
                @csrf
                <x-students.form :student="new \App\Models\Student()" />

                <div class="flex flex-col gap-3 pt-2 sm:flex-row">
                    <x-button type="submit">Create Student</x-button>
                    <x-button variant="secondary" :href="route('students.index')">Cancel</x-button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
