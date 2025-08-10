@props(['align' => 'right', 'width' => '48'])

@php
    $alignmentClasses = $align === 'right' ? 'origin-top-left left-0' : 'origin-top-right right-0';

    $widthClass = match ($width) {
        '48' => 'w-48',
        default => '',
    };
@endphp

<div x-data="{ open: false }" class="relative">
    <div @click="open = !open">
        {{ $trigger }}
    </div>

    <div x-show="open" @click.away="open = false"
        class="absolute z-50 mt-2 rounded-md shadow-lg {{ $widthClass }} {{ $alignmentClasses }}">
        <div class="rounded-md ring-1 ring-black ring-opacity-5 bg-white">
            {{ $content }}
        </div>
    </div>
</div>
