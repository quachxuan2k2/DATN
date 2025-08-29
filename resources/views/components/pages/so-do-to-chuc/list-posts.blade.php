@props([
    'items' => [],
])
<?php

?>
@if ($items)
    <ol class="text-sm text-left list-inside list-decimal space-y-2">
        @foreach ($items as $item)
            <li>
                <a href="{{ $item['url'] ?? '' }}" class="hover:underline underline-offset-4">
                    {{ $item['title'] ?? '' }}
                </a>
            </li>
        @endforeach
    </ol>
@endif
