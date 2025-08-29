@props([
    'type' => 'button',
    'color' => 'primary',
])

<button
	{{ $attributes->class([
	        'inline-flex items-center px-5 py-2 border rounded-md text-base disabled:opacity-25 transition ease-in-out duration-150 tracking-wide',
	        'text-white bg-sky-600 hover:bg-sky-500 focus:outline-none font-normal rounded-md text-base px-4 py-2 text-center' =>
	            $color === 'primary',
	        'text-white bg-transparent hover:!bg-white hover:!text-gray-900 focus:outline-none font-normal text-base px-4 py-2 text-center' =>
	            $color === 'outline',
	        'bg-transparent text-black hover:!bg-primary-600 hover:!text-white focus:outline-none font-normal text-base px-4 py-2 text-center' =>
	            $color === 'test',
	    ])->merge(['type' => $type]) }}>
	{{ $slot }}
</button>
