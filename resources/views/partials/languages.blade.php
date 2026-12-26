<nav class="languages" aria-label="{{ $label ?? 'Language' }}">
    @foreach ($languages as $code => $label)
        <a href="{{ route($page, ['lang' => $code]) }}" lang="{{ $code }}" hreflang="{{ $code }}" @if ($lang === $code) aria-current="true" @endif>{{ $label }}</a>
    @endforeach
</nav>
