@props(['type' => 'submit', 'color' => 'default'])

<button type="{{ $type }}" class="aero-button {{ $color }}">
    {{ $slot }}
</button>
