@props(['name'])

@error($name)
    <span class="invalid-feedback d-block" role="alert">
        {{ $message }}
    </span>
@enderror
