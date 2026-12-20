<x-layouts.app title="Create Course">
    <div class="mx-auto w-full md:max-w-2xl">
        <h1 class="text-2xl font-bold text-gray-900">Create Course</h1>
        <p class="mt-1 mb-6 text-sm text-gray-500">Enter the details of the new course.</p>

        <div class="rounded-lg border border-gray-200 bg-white shadow-sm p-4 sm:p-6">
            <form action="{{ route('courses.store') }}" method="POST" class="space-y-5">
                @csrf
                <x-courses.form :course="new \App\Models\Course(['is_active' => true])" />

                <div class="flex flex-col gap-3 pt-2 sm:flex-row">
                    <x-button type="submit">Create Course</x-button>
                    <x-button variant="secondary" :href="route('courses.index')">Cancel</x-button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
