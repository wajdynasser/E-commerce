@props([
    'href' => '#',
    'method' => null, // pass "post" to render a form+button instead of <a>
])

@if (strtolower((string) $method) === 'post')
    <form method="POST" action="{{ $href }}">
        @csrf
        <button type="submit"
            {{ $attributes->merge(['class' => 'w-full text-right block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100']) }}>
            {{ $slot }}
        </button>
    </form>
@else
    <a href="{{ $href }}"
        {{ $attributes->merge(['class' => 'block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100']) }}>
        {{ $slot }}
    </a>
@endif
