<x-layouts.app title="Edit Course">
    <div class="mx-auto w-full max-w-2xl">
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6 lg:p-8">
            <h1 class="text-2xl font-bold text-gray-900">Edit Course</h1>

            @if($errors->any())
                <div class="mb-6 mt-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                    <h3 class="font-semibold text-red-800">Please fix the following errors:</h3>
                    <ul class="mt-2 list-disc space-y-1 pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="/courses/{{ $course->id }}" method="POST" class="mt-6 space-y-5">
                @csrf
                @method('PUT')

                <x-form-input
                    id="name"
                    name="name"
                    label="Name"
                    type="text"
                    value="{{ old('name', $course->name) }}"
                />

                <x-form-textarea
                    id="description"
                    name="description"
                    label="Description"
                    rows="3"
                >{{ old('description', $course->description) }}</x-form-textarea>

                <x-form-input
                    id="duration"
                    name="duration"
                    label="Duration (weeks)"
                    type="number"
                    min="1"
                    value="{{ old('duration', $course->duration) }}"
                />

                <x-form-input
                    id="fee"
                    name="fee"
                    label="Fee"
                    type="number"
                    step="0.01"
                    min="0"
                    value="{{ old('fee', $course->fee) }}"
                />

                <x-form-select id="difficulty" name="difficulty" label="Difficulty">
                    @foreach(['Easy', 'Medium', 'Hard'] as $level)
                        <option value="{{ $level }}" @selected(old('difficulty', $course->difficulty) === $level)>{{ $level }}</option>
                    @endforeach
                </x-form-select>

                <div class="flex items-center gap-2 pt-1">
                    <input type="hidden" name="is_active" value="0">
                    <input
                        type="checkbox"
                        id="is_active"
                        name="is_active"
                        value="1"
                        class="h-4 w-4 cursor-pointer rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                        @checked(old('is_active', $course->is_active ? '1' : '0') == '1')
                    >
                    <label for="is_active" class="text-sm font-medium text-gray-700">
                        Currently provided (active)
                    </label>
                </div>

                <div class="flex flex-col gap-3 pt-2 sm:flex-row sm:items-center">
                    <button type="submit" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        Update Course
                    </button>
                    <a href="/courses" class="inline-flex cursor-pointer items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm transition-colors hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2">
                        Back to Courses
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
