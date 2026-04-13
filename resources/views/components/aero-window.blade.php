@props(['title'])

<div class="aero-window">
    <div class="aero-titlebar">
        <div class="title-text">{{ $title }}</div>
        <div class="aero-controls">
            <button type="button" class="ctrl-btn min"></button>
            <button type="button" class="ctrl-btn max"></button>
            <button type="button" class="ctrl-btn close"></button>
        </div>
    </div>
    <div class="aero-content">
        {{ $slot }}
    </div>
</div>