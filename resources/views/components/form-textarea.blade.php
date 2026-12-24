@props([
    'label' => null,
    'name' => null,
    'id' => null,
    'rows' => 3,
])

@php
    $textareaId = $id ?? $name;
    $hasError = $name && $errors->has($name);
@endphp

<div class="space-y-1.5">
    @if ($label)
        <label for="{{ $textareaId }}" class="block text-sm font-medium text-gray-700">
            {{ $label }}
        </label>
    @endif

    <textarea
        rows="{{ $rows }}"
        @if ($textareaId) id="{{ $textareaId }}" @endif
        @if ($name) name="{{ $name }}" @endif
        {{ $attributes->merge([
            'class' => 'block w-full rounded-md border bg-white px-3 py-2 text-sm text-gray-900 shadow-sm transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30 '
                . ($hasError ? 'border-red-500 focus:border-red-500 focus:ring-red-200' : 'border-gray-300'),
        ]) }}
    >{{ $slot }}</textarea>

    @if ($name)
        @error($name)
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    @endif
</div>
