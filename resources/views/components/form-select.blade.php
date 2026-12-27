@props([
    'name',
    'label' => null,
    'options' => [],
    'selected' => '',
    'id' => null,
])

@php
    $selectId = $id ?? $name;
    $currentValue = old($name, $selected);
    $hasError = $errors->has($name);
    $borderClass = $hasError
        ? 'border-red-500 focus:border-red-500 focus:ring-red-500/20'
        : 'border-gray-300 focus:border-blue-500 focus:ring-blue-500/20';
@endphp

<div>
    @if($label)
        <label for="{{ $selectId }}" class="mb-1.5 block text-sm font-medium text-gray-700">
            {{ $label }}
        </label>
    @endif

    <select
        id="{{ $selectId }}"
        name="{{ $name }}"
        {{ $attributes->merge([
            'class' => "block w-full rounded-lg border bg-white px-3.5 py-2 text-sm text-gray-900 shadow-xs transition focus:outline-none focus:ring-2 {$borderClass}"
        ]) }}
    >
        @if(!empty($options))
            @foreach($options as $optionValue => $optionLabel)
                @php
                    $val = is_int($optionValue) ? $optionLabel : $optionValue;
                @endphp
                <option value="{{ $val }}" {{ (string) $currentValue === (string) $val ? 'selected' : '' }}>
                    {{ $optionLabel }}
                </option>
            @endforeach
        @else
            {{ $slot }}
        @endif
    </select>

    @error($name)
        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
