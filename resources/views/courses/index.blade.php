<x-layouts.app title="Courses">
    <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Courses</h1>
            <p class="mt-1 text-sm text-gray-500">View, search and manage training courses.</p>
        </div>
        <x-button :href="route('courses.create')">Create Course</x-button>
    </div>

    <div class="rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 p-4">
            <label for="course-search" class="mb-1 block text-sm font-medium text-gray-700">Search Courses</label>
            <input type="search" id="course-search" placeholder="Search by course name..." maxlength="255"
                   class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-base text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none sm:text-sm md:max-w-sm">
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] text-left text-sm whitespace-nowrap [&_td]:px-4 [&_td]:py-3 [&_th]:px-4 [&_th]:py-3">
                <thead class="border-b border-gray-200 bg-gray-100 font-semibold text-gray-600">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Duration</th>
                        <th>Fee</th>
                        <th>Difficulty</th>
                        <th>Active</th>
                        <th>Owner</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results">
                    @forelse ($courses as $course)
                        <tr class="border-b border-gray-200 last:border-b-0 hover:bg-gray-50">
                            <td>{{ $course->id }}</td>
                            <td class="min-w-48 font-medium whitespace-normal">{{ $course->name }}</td>
                            <td>{{ $course->duration }} weeks</td>
                            <td>{{ number_format((float) $course->fee, 2) }}</td>
                            <td>{{ $course->difficulty }}</td>
                            <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                            <td>{{ $course->user?->name ?? 'User #'.$course->user_id }}</td>
                            <td>
                                <div class="flex items-center gap-2">
                                    <x-button size="sm" variant="secondary" :href="route('courses.show', $course)">View</x-button>
                                    <x-button size="sm" variant="secondary" :href="route('courses.edit', $course)">Edit</x-button>
                                    <x-delete-form size="sm" :action="route('courses.destroy', $course)" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-gray-500">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');

        let searchTimeout;
        let searchController = null;

        async function searchCourses(search) {
            // Cancel the previous request so an older response cannot replace newer results.
            searchController?.abort();
            searchController = new AbortController();

            const params = new URLSearchParams({ search });

            try {
                const response = await fetch(`{{ route('courses.search', absolute: false) }}?${params}`, {
                    headers: { Accept: 'application/json' },
                    signal: searchController.signal,
                });

                if (!response.ok) {
                    throw new Error(`Server responded with status ${response.status}`);
                }

                const courses = await response.json();

                courseResults.innerHTML = courses.length === 0
                    ? buildMessageRow('No courses found.')
                    : courses.map(buildTableRow).join('');
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Course search failed:', error);
                courseResults.innerHTML = buildMessageRow('Unable to search courses. Please try again.', 'text-red-600');
            }
        }

        // Debounce: only search once the user has stopped typing for 300ms.
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => searchCourses(this.value.trim()), 300);
        });

        // Course names are typed in by users, so they must be escaped before going into innerHTML.
        function escapeHtml(value) {
            const element = document.createElement('div');
            element.textContent = value ?? '';

            return element.innerHTML;
        }

        function buildMessageRow(message, cssClass = 'text-gray-500') {
            return `<tr><td colspan="8" class="${cssClass}">${message}</td></tr>`;
        }

        function formatFee(fee) {
            return Number(fee).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            return `
                <tr class="border-b border-gray-200 last:border-b-0 hover:bg-gray-50">
                    <td>${course.id}</td>
                    <td class="min-w-48 font-medium whitespace-normal">${escapeHtml(course.name)}</td>
                    <td>${course.duration} weeks</td>
                    <td>${formatFee(course.fee)}</td>
                    <td>${escapeHtml(course.difficulty)}</td>
                    <td>${course.is_active ? 'Yes' : 'No'}</td>
                    <td>${escapeHtml(course.user?.name ?? `User #${course.user_id}`)}</td>
                    <td>
                        <div class="flex items-center gap-2">
                            <x-button size="sm" variant="secondary" href="/courses/${course.id}">View</x-button>
                            <x-button size="sm" variant="secondary" href="/courses/${course.id}/edit">Edit</x-button>
                            <form action="/courses/${course.id}" method="POST" class="flex flex-col"
                                  onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <x-button type="submit" size="sm" variant="danger">Delete</x-button>
                            </form>
                        </div>
                    </td>
                </tr>
            `;
        }
    </script>
</x-layouts.app>
