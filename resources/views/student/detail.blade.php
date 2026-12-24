<x-layouts.app title="Student Details">
    <div class="mx-auto w-full max-w-4xl space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Student Details</h1>
                <p class="mt-1 text-sm text-gray-500">View the complete information for this student.</p>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <a href="/students/{{ $student->id }}/edit" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    Edit Student
                </a>
                <a href="/students" class="inline-flex cursor-pointer items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm transition-colors hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2">
                    Back to Students
                </a>
            </div>
        </div>

        @if(session('success'))
            <x-alert :message="session('success')" />
        @endif

        <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-6">
            <dl class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <dt class="text-sm font-medium text-gray-500">ID</dt>
                    <dd class="mt-1 text-base font-semibold text-gray-900">{{ $student->id }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Name</dt>
                    <dd class="mt-1 text-base font-semibold text-gray-900">{{ $student->name }}</dd>
                </div>

                <div class="min-w-0">
                    <dt class="text-sm font-medium text-gray-500">Email</dt>
                    <dd class="mt-1 break-words text-base font-semibold text-gray-900">{{ $student->email }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Phone</dt>
                    <dd class="mt-1 text-base font-semibold text-gray-900">{{ $student->phone }}</dd>
                </div>

                <div class="md:col-span-2">
                    <dt class="text-sm font-medium text-gray-500">Address</dt>
                    <dd class="mt-1 break-words text-base text-gray-900">{{ $student->address }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Date of Birth</dt>
                    <dd class="mt-1 text-base font-semibold text-gray-900">{{ $student->date_of_birth }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Created</dt>
                    <dd class="mt-1 text-base text-gray-900">{{ $student->created_at }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500">Updated</dt>
                    <dd class="mt-1 text-base text-gray-900">{{ $student->updated_at }}</dd>
                </div>
            </dl>
        </div>
    </div>
</x-layouts.app>
