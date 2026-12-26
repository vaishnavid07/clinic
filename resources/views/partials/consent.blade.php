<div class="field">
    <label class="check"><input type="checkbox" id="consent" name="consent" value="1" required @error('consent') aria-invalid="true" aria-describedby="consent-error" @enderror @checked(old('consent'))> <span>{{ $text }} See the <a href="{{ route('privacy') }}">privacy notice</a>.</span></label>
    @error('consent')<p class="error" id="consent-error">{{ $message }}</p>@enderror
</div>
