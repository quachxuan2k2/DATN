<button
    {{ $attributes->merge(['class' => 'text-base font-medium hover:text-primary-700 transition transition delay-50']) }}>
    {{ $slot }}
</button>
