@props([
    'name' => 'required',
])


@error('descriptions')
    <p class="text-sm text-error mt-1">{{ $message }}</p>
@enderror
