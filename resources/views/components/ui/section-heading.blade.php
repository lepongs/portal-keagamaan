@props([
    'eyebrow' => null,
    'title',
    'description' => null,
    'eyebrowClass' => 'text-light-primary',
])

<div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md border-b border-light-outline-variant pb-gutter-md">
    <div class="flex flex-col gap-gutter-xs">
        @if ($eyebrow)
            <span class="font-label text-label-md {{ $eyebrowClass }} uppercase">{{ $eyebrow }}</span>
        @endif
        <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">{{ $title }}</h2>
        @if ($description)
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $description }}</p>
        @endif
    </div>
    @isset($action)
        <div class="flex flex-wrap items-center gap-gutter-sm shrink-0">
            {{ $action }}
        </div>
    @endisset
</div>
