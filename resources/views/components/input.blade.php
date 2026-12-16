@props(['label', 'name', 'type' => 'text', 'value' => null, 'hint' => null, 'id' => null])

@php
    $id ??= str_replace(['[', ']', '.'], ['_', '', '_'], $name);
    $errorKey = str_replace(['[', ']'], ['.', ''], $name);
    $hasError = $errors->has($errorKey);
@endphp

<div {{ $attributes->only('class')->merge(['class' => 'space-y-1.5']) }}>
    <label for="{{ $id }}" class="block text-meta font-semibold text-ink">{{ $label }}</label>
    @if ($type === 'textarea')
        <textarea id="{{ $id }}" name="{{ $name }}" rows="3"
            {{ $attributes->except('class')->merge(['class' => 'field'.($hasError ? ' field-error' : '')]) }}
            @if ($hasError) aria-invalid="true" aria-describedby="{{ $id }}_error" @endif>{{ old($errorKey, $value) }}</textarea>
    @else
        <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}"
            @unless (in_array($type, ['file', 'password'])) value="{{ old($errorKey, $value) }}" @endunless
            {{ $attributes->except('class')->merge(['class' => 'field'.($hasError ? ' field-error' : '')]) }}
            @if ($hasError) aria-invalid="true" aria-describedby="{{ $id }}_error" @endif>
    @endif
    @if ($hint && ! $hasError)
        <p class="text-meta text-ink-muted">{{ $hint }}</p>
    @endif
    @error($errorKey)
        <p id="{{ $id }}_error" class="text-meta text-negative">{{ $message }}</p>
    @enderror
</div>
