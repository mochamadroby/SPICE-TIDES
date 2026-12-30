@props(['href' => null, 'variant' => 'gold'])
@if ($href)
    <a href="{{ $href }}" {{ $attributes->class(['btn', "btn-$variant"]) }}>{{ $slot }}</a>
@else
    <button {{ $attributes->merge(['type' => 'button'])->class(['btn', "btn-$variant"]) }}>{{ $slot }}</button>
@endif
