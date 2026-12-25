@props(['action', 'method' => 'PATCH', 'confirm' => null])
{{-- A button that changes data. It is a form, not a link, so other sites cannot trigger it. --}}
<form action="{{ $action }}" method="post" class="d-inline" @if ($confirm) onsubmit="return confirm(@js($confirm))" @endif>
    @csrf
    @method($method)
    <button type="submit" {{ $attributes->merge(['class' => 'border-0']) }}>{{ $slot }}</button>
</form>
