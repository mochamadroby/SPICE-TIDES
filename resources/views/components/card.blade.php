@props(['title', 'tag' => null])
<article {{ $attributes->class('lift') }}>
    @if ($tag)<p class="mb-2 text-xs font-bold text-biolum">{{ $tag }}</p>@endif
    <h3 class="font-display text-lg text-brass-300">{{ $title }}</h3>
    <div class="mt-2 text-sm leading-relaxed">{{ $slot }}</div>
</article>
