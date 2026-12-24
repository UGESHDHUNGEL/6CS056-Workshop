@props(['message' => null, 'type' => 'success'])

@php
    $styles = match ($type) {
        'error' => 'border-red-200 bg-red-50 text-red-700',
        'warning' => 'border-yellow-200 bg-yellow-50 text-yellow-800',
        default => 'border-green-200 bg-green-50 text-green-700',
    };
@endphp

@if ($message)
    <div {{ $attributes->merge(['class' => "mb-6 rounded-lg border px-4 py-3 text-sm {$styles}"]) }} role="alert">
        {{ $message }}
    </div>
@endif
