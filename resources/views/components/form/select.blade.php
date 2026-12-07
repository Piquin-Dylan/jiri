@props([
    'name',
    'id',
    'options' => [],
    'selected' => null,
    'label_name' => null,
])

@php
    $color = match ((string) $selected) {
        'evaluator' => 'bg-blue-50 text-blue-700 border-blue-300 p-3',
        'evaluated' => 'bg-emerald-50 text-emerald-700 border-emerald-300 p-3',
        default => 'bg-white text-gray-500 border-gray-300 p-3',
    };
@endphp

<div class="flex flex-col">
    @if($label_name)
        <label for="{{ $id }}" class="pb-1 text-xs font-semibold uppercase text-gray-700">
            {{ $label_name }}
        </label>
    @endif

    <select name="{{ $name }}" id="{{ $id }}"
        {{ $attributes->class(['rounded-lg border text-sm font-medium', $color]) }}>
        <option value="">-- Sélectionner --</option>
        @foreach($options as $option)
            <option value="{{ $option->value }}" @selected((string) $selected === $option->value)>
                {{ $option->name }}
            </option>
        @endforeach
    </select>
</div>
