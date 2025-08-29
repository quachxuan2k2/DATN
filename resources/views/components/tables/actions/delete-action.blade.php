@props([
    'color' => 'primary',
    'href' => null,
    'label' => 'Delete',
    'title' => 'Confirm delete',
    'content' => 'Are you sure?'
])
<div {{ $attributes->class(['text-sm']) }}>
    <form method="POST" action="{{ $href }}">
        @csrf
        @method('DELETE')
        <button
            onclick="return confirm('Confirm delete?')"
            type="submit"
            {{ $attributes->class(['hover:decoration-auto hover:underline underline-offset-2 flex flex-row space-x-1', 'text-' . $color . '-500']) }}
        >
            @if($icon)
                <div class="h-4 w-4 my-auto mr-2">
                    {{ $icon }}
                </div>
            @endif
            {{$label}}
        </button>
    </form>
    </div>
