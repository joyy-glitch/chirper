<form method="POST" action="/chirps" class="mb-8">
    @csrf

    <textarea
        name="message"
        placeholder="What's on your mind?"
        class="textarea textarea-bordered w-full @error('message') textarea-error @enderror"
        required
        maxlength="255"
    >{{ old('message') }}</textarea>

    @error('message')
        <p class="text-error text-sm mt-1">{{ $message }}</p>
    @enderror

    <button type="submit" class="btn btn-primary mt-3">
        Chirp
    </button>
</form>