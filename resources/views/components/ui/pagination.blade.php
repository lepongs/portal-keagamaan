@props(['paginator'])

@if ($paginator->hasPages())
    <nav aria-label="Paginasi halaman" class="flex flex-col sm:flex-row items-center justify-between gap-gutter-md pt-gutter-md border-t border-light-outline-variant">
        <p class="font-body text-body-sm text-light-on-surface-variant tabular-nums">
            Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} entri
        </p>

        <ul class="inline-flex items-center gap-gutter-xs">
            @if ($paginator->onFirstPage())
                <li>
                    <span aria-disabled="true" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full bg-light-surface-container text-light-outline font-label text-label-md cursor-not-allowed">
                        <x-ui.icon name="chevron_left" class="text-[16px]" /> Sebelumnya
                    </span>
                </li>
            @else
                <li>
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full bg-light-surface border border-light-outline-variant text-light-on-surface font-label text-label-md hover:border-light-primary hover:text-light-primary transition-colors duration-state-change">
                        <x-ui.icon name="chevron_left" class="text-[16px]" /> Sebelumnya
                    </a>
                </li>
            @endif

            @foreach ($paginator->getUrlRange(1, $paginator->lastPage()) as $page => $url)
                <li>
                    <a href="{{ $url }}" @if ($page == $paginator->currentPage()) aria-current="page" @endif
                        class="w-9 h-9 inline-flex items-center justify-center rounded-full font-mono text-mono-sm tabular-nums transition-colors duration-state-change {{ $page == $paginator->currentPage() ? 'bg-light-primary text-light-on-primary border border-light-primary' : 'bg-light-surface border border-light-outline-variant text-light-on-surface-variant hover:border-light-primary hover:text-light-primary' }}">
                        {{ $page }}
                    </a>
                </li>
            @endforeach

            @if ($paginator->hasMorePages())
                <li>
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full bg-light-surface border border-light-outline-variant text-light-on-surface font-label text-label-md hover:border-light-primary hover:text-light-primary transition-colors duration-state-change">
                        Berikutnya <x-ui.icon name="chevron_right" class="text-[16px]" />
                    </a>
                </li>
            @else
                <li>
                    <span aria-disabled="true" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full bg-light-surface-container text-light-outline font-label text-label-md cursor-not-allowed">
                        Berikutnya <x-ui.icon name="chevron_right" class="text-[16px]" />
                    </span>
                </li>
            @endif
        </ul>
    </nav>
@endif
