@props([
    'type' => 'text',
    'disabled' => false,
    'id' => null,
])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge([
    'class' =>
        'w-full rounded-md shadow-sm border-gray-300 focus:border-primary-300 focus:ring focus:ring-primary-200 focus:ring-opacity-50',
    'id' => $id,
    'name' => $id,
    'type' => $type,
    'value' => old($id),
]) !!}>
