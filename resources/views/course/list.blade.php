<x-layouts.app title="Courses">
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Courses</h1>
                <p class="mt-1 text-sm text-gray-500">Browse and manage the training courses available at the institute.</p>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <a href="/courses/create" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">Create Course</a>
                <a href="/students" class="inline-flex cursor-pointer items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm transition-colors hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2">Students</a>
            </div>
        </div>

        @if(session('success'))
            <x-alert :message="session('success')" />
        @endif

        <div class="rounded-xl border border-gray-200 bg-white shadow-sm">
            <!-- Course Search -->
            <div class="border-b border-gray-200 p-4 sm:p-6">
                <label for="course-search" class="block text-sm font-medium text-gray-700">
                    Search Courses
                </label>
                <input
                    type="search"
                    id="course-search"
                    placeholder="Enter course name..."
                    class="mt-1.5 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30 sm:max-w-md"
                >
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[720px] border-collapse text-left">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="whitespace-nowrap border-b border-gray-200 px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">ID</th>
                            <th scope="col" class="whitespace-nowrap border-b border-gray-200 px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Name</th>
                            <th scope="col" class="whitespace-nowrap border-b border-gray-200 px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Duration (weeks)</th>
                            <th scope="col" class="whitespace-nowrap border-b border-gray-200 px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Fee</th>
                            <th scope="col" class="whitespace-nowrap border-b border-gray-200 px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Difficulty</th>
                            <th scope="col" class="whitespace-nowrap border-b border-gray-200 px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Active</th>
                            <th scope="col" class="whitespace-nowrap border-b border-gray-200 px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Actions</th>
                        </tr>
                    </thead>

                    <tbody id="course-results">
                        @forelse($courses as $course)
                            <tr class="border-b border-gray-100 transition-colors hover:bg-gray-50">
                                <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">{{ $course->id }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-sm font-medium text-gray-900">{{ $course->name }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">{{ $course->duration }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">{{ number_format($course->fee, 2) }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">{{ $course->difficulty }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">{{ $course->is_active ? 'Yes' : 'No' }}</td>

                                <td class="whitespace-nowrap px-4 py-3 text-sm">
                                    <div class="flex items-center gap-2">
                                        <a href="/courses/{{ $course->id }}" class="inline-flex items-center rounded-md border border-gray-300 bg-white px-2.5 py-1.5 text-xs font-medium text-gray-700 transition-colors hover:bg-gray-50">View</a>

                                        <a href="/courses/{{ $course->id }}/edit" class="inline-flex items-center rounded-md border border-gray-300 bg-white px-2.5 py-1.5 text-xs font-medium text-gray-700 transition-colors hover:bg-gray-50">Edit</a>

                                        <form
                                            action="/courses/{{ $course->id }}"
                                            method="POST"
                                            class="inline"
                                            onsubmit="return confirm('Delete this course?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="inline-flex cursor-pointer items-center rounded-md border border-red-200 bg-red-50 px-2.5 py-1.5 text-xs font-medium text-red-700 transition-colors hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-8 text-center text-sm text-gray-500">No courses found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

<script>

// Course search elements
const searchInput = document.getElementById('course-search');
const courseResults = document.getElementById('course-results');

const searchUrl = @json(route('courses.search'));
const csrfToken = @json(csrf_token());

// Variables for debouncing and cancellation
let searchTimeout;
let searchController = null;


// Function to search courses
async function searchCourses(search) {

    // Cancel previous request
    if (searchController) {
        searchController.abort();
    }

    // Create new AbortController
    searchController = new AbortController();

    // Create search URL
    const params = new URLSearchParams({
        search: search
    });

    try {

        // Send Fetch API request
        const response = await fetch(
            `${searchUrl}?${params}`,
            {
                signal: searchController.signal,
                headers: {
                    'Accept': 'application/json'
                }
            }
        );

        // Check response
        if (!response.ok) {
            throw new Error('Failed to fetch courses');
        }

        // Convert response to JSON
        const courses = await response.json();

        // Display courses
        if (courses.length === 0) {

            courseResults.innerHTML = `
                <tr>
                    <td colspan="7" class="px-4 py-8 text-center text-sm text-gray-500">No courses found.</td>
                </tr>
            `;

            return;
        }

        // Build table rows
        courseResults.innerHTML = courses
            .map(course => buildTableRow(course))
            .join('');

    } catch (error) {

        if (error.name === 'AbortError') {
            return;
        }

        console.error('Search error:', error);

        courseResults.innerHTML = `
            <tr>
                <td colspan="7" class="px-4 py-8 text-center text-sm text-red-600">Unable to load courses.</td>
            </tr>
        `;
    }
}


// Function to safely escape HTML
function escapeHTML(value) {

    return String(value ?? '').replace(/[&<>"']/g, char => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    }[char]));

}


// Function to build course table rows
function buildTableRow(course) {

    const id = Number(course.id);

    if (!Number.isSafeInteger(id) || id <= 0) {
        return '';
    }

    const name = escapeHTML(course.name);
    const duration = escapeHTML(course.duration);
    const fee = Number(course.fee).toFixed(2);
    const difficulty = escapeHTML(course.difficulty);
    const active = course.is_active ? 'Yes' : 'No';

    return `
        <tr class="border-b border-gray-100 transition-colors hover:bg-gray-50">
            <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">${id}</td>
            <td class="whitespace-nowrap px-4 py-3 text-sm font-medium text-gray-900">${name}</td>
            <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">${duration}</td>
            <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">${fee}</td>
            <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">${difficulty}</td>
            <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">${active}</td>

            <td class="whitespace-nowrap px-4 py-3 text-sm">
                <div class="flex items-center gap-2">
                    <a href="/courses/${id}" class="inline-flex items-center rounded-md border border-gray-300 bg-white px-2.5 py-1.5 text-xs font-medium text-gray-700 transition-colors hover:bg-gray-50">View</a>

                    <a href="/courses/${id}/edit" class="inline-flex items-center rounded-md border border-gray-300 bg-white px-2.5 py-1.5 text-xs font-medium text-gray-700 transition-colors hover:bg-gray-50">Edit</a>

                    <form
                        action="/courses/${id}"
                        method="POST"
                        class="inline"
                        onsubmit="return confirm('Delete this course?')"
                    >
                        <input type="hidden"
                            name="_token"
                            value="${csrfToken}">

                        <input type="hidden"
                            name="_method"
                            value="DELETE">

                        <button type="submit" class="inline-flex cursor-pointer items-center rounded-md border border-red-200 bg-red-50 px-2.5 py-1.5 text-xs font-medium text-red-700 transition-colors hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">Delete</button>
                    </form>
                </div>
            </td>
        </tr>
    `;
}


// Debouncing implementation
searchInput.addEventListener('input', function () {

    // Clear previous timeout
    clearTimeout(searchTimeout);

    // Wait 500 milliseconds
    searchTimeout = setTimeout(() => {

        searchCourses(searchInput.value);

    }, 500);

});

</script>
</x-layouts.app>
