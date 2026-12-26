<div class="field">
    <label class="check"><input type="checkbox" name="consent" value="1" required @checked(old('consent'))> <span>{{ $text }} See the <a href="{{ route('privacy') }}">privacy notice</a>.</span></label>
    @error('consent')<p class="error">{{ $message }}</p>@enderror
</div>
