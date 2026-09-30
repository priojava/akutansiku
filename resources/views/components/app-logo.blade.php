@props(['class' => 'w-10 h-10'])

<div {{ $attributes->merge(['class' => 'inline-flex items-center justify-center shrink-0 ' . $class]) }}>
    <img src="{{ asset('images/logo.svg') }}" alt="Akuntansiku Logo" class="w-full h-full object-contain" />
</div>
