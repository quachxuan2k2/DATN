@props([
    'id' => null,
    'placeholder' => 'Choose a file...',
    'accept' => 'image/png, image/jpeg, image/jpg',
])
<label
	class="file-upload flex w-full cursor-pointer flex-row rounded-md border-gray-300 text-gray-500 shadow-sm hover:border-primary-300 hover:ring hover:ring-primary-200 hover:ring-opacity-50 focus:border-primary-300 focus:ring focus:ring-primary-200 focus:ring-opacity-50"
	for="{{ $id }}" x-data="{ files: null }">
	<input type="file" class="sr-only" id="{{ $id }}" name="{{ $id }}"
		x-on:change="files = Object.values($event.target.files)" accept="{{ $accept }}">
	<x-heroicon-o-photo class="my-auto h-5"></x-heroicon-o-photo>
	<div class="ml-2" x-text="files ? files.map(file => file.name).join(', ') : '{{ $placeholder }}'"></div>
</label>
