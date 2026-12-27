@props([
    'type' => 'success',
    'message' => null,
])

@php
    $styles = match ($type) {
        'error' => 'bg-red-50 border-red-200 text-red-800',
        default => 'bg-green-50 border-green-200 text-green-800',
    };
@endphp

<div {{ $attributes->merge(['class' => "mb-6 rounded-lg border px-4 py-3 text-sm font-medium {$styles}"]) }} role="alert">
    {{ $message ?? $slot }}
</div>
