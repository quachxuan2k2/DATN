@props(['title' => 'Title'])

<div class="flex min-h-screen w-screen items-center justify-center bg-slate-50">
	<div class="w-full max-w-lg rounded-lg border border-gray-200 bg-white p-6 shadow">
		{{ $slot }}
	</div>
</div>
