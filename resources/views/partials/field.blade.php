@php $type ??= 'text'; $hint ??= null; $required ??= true; @endphp
<div class="field">
    <label for="{{ $name }}">{{ $label }}@unless ($required) <span class="optional">(optional)</span>@endunless</label>
    @if ($hint)<p class="hint" id="{{ $name }}-hint">{{ $hint }}</p>@endif
    @php
        $previous = old($name);
        $inputValue = is_scalar($previous) ? $previous : '';
        $described = trim(($hint ? "$name-hint " : '').($errors->has($name) ? "$name-error" : ''));
        $attrs = 'id="'.$name.'" name="'.$name.'"'.($required ? ' required' : '').($described ? ' aria-describedby="'.$described.'"' : '').($errors->has($name) ? ' aria-invalid="true"' : '');
    @endphp
    @if ($type === 'select')
        <select {!! $attrs !!}>
            <option value="">Choose one</option>
            @foreach ($options as $value => $text)<option value="{{ $value }}" @selected(old($name, $selected ?? '') === $value)>{{ $text }}</option>@endforeach
        </select>
    @elseif ($type === 'textarea')
        <textarea {!! $attrs !!} rows="6" maxlength="3000">{{ $inputValue }}</textarea>
    @else
        <input type="{{ $type }}" {!! $attrs !!} value="{{ $inputValue }}" @isset($autocomplete) autocomplete="{{ $autocomplete }}" @endisset @isset($min) min="{{ $min }}" @endisset @isset($max) max="{{ $max }}" @endisset>
    @endif
    @error($name)<p class="error" id="{{ $name }}-error">{{ $message }}</p>@enderror
</div>
