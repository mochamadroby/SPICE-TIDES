@props(['id', 'title'])
<section id="{{ $id }}" class="mx-auto max-w-6xl px-5 py-16">
    <h2 class="mb-6 font-display text-3xl text-brass-300">{{ $title }}</h2>
    {{ $slot }}
</section>
