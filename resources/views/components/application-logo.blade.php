@props(['class' => 'size-10'])

<img src="{{ asset('images/logo.svg') }}" alt="Logo SMP Negeri 2 Tangerang" {{ $attributes->merge(['class' => $class . ' object-contain drop-shadow-sm select-none']) }}>
