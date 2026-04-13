@props(['name', 'label', 'type' => 'text', 'placeholder' => ''])

<div class="form-group">
    <label for="{{ $name }}">{{ $label }}</label>
    @if($type === 'textarea')
        <textarea id="{{ $name }}" name="{{ $name }}" placeholder="{{ $placeholder }}" required>{{ old($name) }}</textarea>
    @elseif($type === 'select-gender')
        <select id="{{ $name }}" name="{{ $name }}" required>
            <option value="">Select Gender</option>
            <option value="male" {{ old($name) == 'male' ? 'selected' : '' }}>Male</option>
            <option value="female" {{ old($name) == 'female' ? 'selected' : '' }}>Female</option>
        </select>
    @else
        <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}" value="{{ old($name) }}" placeholder="{{ $placeholder }}" required>
    @endif

    @error($name)
        <span class="error-text">{{ $message }}</span>
    @enderror
</div>
