@props([
    'name',
    'label' => null,
    'value' => '',
    'id' => null,
    'rows' => 4,
])

@php
    $textareaId = $id ?? $name;
    $hasError = $errors->has($name);
    $borderClass = $hasError
        ? 'border-red-500 focus:border-red-500 focus:ring-red-500/20'
        : 'border-gray-300 focus:border-blue-500 focus:ring-blue-500/20';
@endphp

<div>
    @if($label)
        <label for="{{ $textareaId }}" class="mb-1.5 block text-sm font-medium text-gray-700">
            {{ $label }}
        </label>
    @endif

    <textarea
        id="{{ $textareaId }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        {{ $attributes->merge([
            'class' => "block w-full rounded-lg border bg-white px-3.5 py-2 text-sm text-gray-900 shadow-xs transition placeholder:text-gray-400 focus:outline-none focus:ring-2 {$borderClass}"
        ]) }}
    >{{ old($name, $value) }}</textarea>

    @error($name)
        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
