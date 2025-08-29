@props([
    'disabled' => false,
    'id' => null,
    'checked' => false,
    'label' => '',
])

<div class="flex items-center">
	<input {{ $disabled ? 'disabled' : '' }} {{ $checked ? 'checked' : '' }} id="{{ $id }}" type="checkbox"
		value="" class="h-4 w-4 rounded border-gray-300 bg-gray-100 text-primary-600 focus:ring-2 focus:ring-primary-500"
		name="{{ $id }}">
	<label for="{{ $id }}" class="ml-2 text-sm font-medium text-gray-400 dark:text-gray-500">
		{{ $label }}
	</label>
</div>
