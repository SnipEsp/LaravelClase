@props(['nomError'])
@error($nomError)
    <p class="text-red-600 italic text-sm mt-1">{{ $message }}</p>
@enderror
