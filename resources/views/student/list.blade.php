<x-layouts.app title="Students">
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Students</h1>
                <p class="mt-1 text-sm text-gray-500">Search and manage student records across the institute.</p>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <a href="{{ route('students.create') }}" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">Create Student</a>
                <a href="/courses" class="inline-flex cursor-pointer items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm transition-colors hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2">Courses</a>
            </div>
        </div>

        @if(session('success'))
            <x-alert :message="session('success')" />
        @endif

        <div class="rounded-xl border border-gray-200 bg-white shadow-sm">
            <!-- Student Search -->
            <div class="border-b border-gray-200 p-4 sm:p-6">
                <label for="student-search" class="block text-sm font-medium text-gray-700">
                    Search Students
                </label>
                <input
                    type="search"
                    id="student-search"
                    placeholder="Search by name, email or phone..."
                    class="mt-1.5 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30 sm:max-w-md"
                >
            </div>

            <!-- Student Table -->
            <div class="overflow-x-auto">
                <table class="w-full min-w-[600px] border-collapse text-left">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="whitespace-nowrap border-b border-gray-200 px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">ID</th>
                            <th scope="col" class="whitespace-nowrap border-b border-gray-200 px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Name</th>
                            <th scope="col" class="whitespace-nowrap border-b border-gray-200 px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Email</th>
                            <th scope="col" class="whitespace-nowrap border-b border-gray-200 px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Phone</th>
                            <th scope="col" class="whitespace-nowrap border-b border-gray-200 px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Actions</th>
                        </tr>
                    </thead>

                    <tbody id="student-table-body">
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-sm text-gray-500">Loading students...</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="flex flex-col items-center justify-between gap-3 border-t border-gray-200 px-4 py-4 sm:flex-row sm:px-6">
                <button
                    type="button"
                    id="student-previous"
                    disabled
                    class="inline-flex w-full cursor-pointer items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm transition-colors hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 sm:w-auto"
                >
                    Previous
                </button>

                <span id="student-page" class="text-sm font-medium text-gray-600">Page 1</span>

                <button
                    type="button"
                    id="student-next"
                    disabled
                    class="inline-flex w-full cursor-pointer items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm transition-colors hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 sm:w-auto"
                >
                    Next
                </button>
            </div>
        </div>
    </div>

<script>

// HTML elements
const searchInput = document.getElementById('student-search');
const studentTable = document.getElementById('student-table-body');
const previousButton = document.getElementById('student-previous');
const nextButton = document.getElementById('student-next');
const pageLabel = document.getElementById('student-page');

// Laravel route and CSRF token
const dataUrl = @json(route('students.data'));
const csrfToken = @json(csrf_token());

// Pagination variables
let currentStudentPage = 1;
let lastStudentPage = 1;

// Debouncing and AbortController
let searchTimeout;
let studentController = null;


// Escape HTML to prevent HTML injection
function escapeHTML(value) {

    return String(value ?? '').replace(/[&<>"']/g, char => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    }[char]));

}


// Render student records
function renderStudents(students) {

    if (students.length === 0) {
        return `
            <tr>
                <td colspan="5" class="px-4 py-8 text-center text-sm text-gray-500">No students found.</td>
            </tr>
        `;
    }

    return students.map(student => {

        const id = Number(student.id);

        if (!Number.isSafeInteger(id) || id <= 0) {
            return '';
        }

        return `
            <tr class="border-b border-gray-100 transition-colors hover:bg-gray-50">
                <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">${id}</td>
                <td class="whitespace-nowrap px-4 py-3 text-sm font-medium text-gray-900">${escapeHTML(student.name)}</td>
                <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">${escapeHTML(student.email)}</td>
                <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">${escapeHTML(student.phone)}</td>

                <td class="whitespace-nowrap px-4 py-3 text-sm">
                    <div class="flex items-center gap-2">
                        <a href="/students/${id}" class="inline-flex items-center rounded-md border border-gray-300 bg-white px-2.5 py-1.5 text-xs font-medium text-gray-700 transition-colors hover:bg-gray-50">View</a>

                        <a href="/students/${id}/edit" class="inline-flex items-center rounded-md border border-gray-300 bg-white px-2.5 py-1.5 text-xs font-medium text-gray-700 transition-colors hover:bg-gray-50">Edit</a>

                        <form
                            action="/students/${id}"
                            method="POST"
                            class="inline"
                            onsubmit="return confirm('Delete this student?')"
                        >
                            <input
                                type="hidden"
                                name="_token"
                                value="${csrfToken}"
                            >

                            <input
                                type="hidden"
                                name="_method"
                                value="DELETE"
                            >

                            <button type="submit" class="inline-flex cursor-pointer items-center rounded-md border border-red-200 bg-red-50 px-2.5 py-1.5 text-xs font-medium text-red-700 transition-colors hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
        `;

    }).join('');

}


// Update pagination buttons
function updatePagination(currentPage, lastPage) {

    currentStudentPage = currentPage;
    lastStudentPage = lastPage;

    previousButton.disabled = currentPage <= 1;
    nextButton.disabled = currentPage >= lastPage;

    pageLabel.textContent =
        `Page ${currentPage} of ${lastPage}`;

}


// Load students using Fetch API
async function loadStudents(page = 1) {

    // Cancel previous request
    if (studentController) {
        studentController.abort();
    }

    // Create new AbortController
    studentController = new AbortController();

    // Get search value
    const search = searchInput.value;

    // Build request URL
    const params = new URLSearchParams({
        search: search,
        page: page
    });

    try {

        // Send Fetch API request
        const response = await fetch(
            `${dataUrl}?${params}`,
            {
                signal: studentController.signal,
                headers: {
                    'Accept': 'application/json'
                }
            }
        );

        // Check response
        if (!response.ok) {
            throw new Error('Failed to load students.');
        }

        // Convert JSON response
        const data = await response.json();

        // Update student table
        studentTable.innerHTML = renderStudents(data.students);

        // Update pagination
        updatePagination(
            data.current_page,
            data.last_page
        );

    } catch (error) {

        if (error.name === 'AbortError') {
            return;
        }

        console.error('Student loading error:', error);

        studentTable.innerHTML = `
            <tr>
                <td colspan="5" class="px-4 py-8 text-center text-sm text-red-600">
                    Unable to load students.
                </td>
            </tr>
        `;

    }

}


// Initial loading
document.addEventListener('DOMContentLoaded', function () {

    loadStudents(1);

});


// Next button
nextButton.addEventListener('click', function () {

    if (currentStudentPage < lastStudentPage) {
        loadStudents(currentStudentPage + 1);
    }

});


// Previous button
previousButton.addEventListener('click', function () {

    if (currentStudentPage > 1) {
        loadStudents(currentStudentPage - 1);
    }

});


// Debounced search
searchInput.addEventListener('input', function () {

    clearTimeout(searchTimeout);

    searchTimeout = setTimeout(function () {

        // Search starts from page 1
        loadStudents(1);

    }, 500);

});

</script>
</x-layouts.app>
