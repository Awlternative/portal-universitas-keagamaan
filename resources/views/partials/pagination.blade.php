@if ($paginator->hasPages())
    @php
        $current = $paginator->currentPage();
        $last = $paginator->lastPage();
        $start = max(1, $current - 2);
        $end = min($last, $current + 2);
    @endphp

    <nav role="navigation" aria-label="Navigasi halaman" class="mt-10 flex flex-col items-center gap-4">
        <p class="text-center font-body text-body-md text-on-surface-variant">
            Menampilkan
            <span class="font-mono text-mono-sm font-medium text-on-surface">{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}</span>
            dari
            <span class="font-mono text-mono-sm font-medium text-on-surface">{{ $paginator->total() }}</span>
            {{ $itemLabel ?? 'agenda' }}
        </p>

        <div class="flex items-center gap-2">
            {{-- Sebelumnya --}}
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" aria-label="Halaman sebelumnya" class="inline-flex h-10 items-center justify-center gap-1 rounded border border-outline-variant bg-surface-container-lowest px-3 font-label text-label-lg text-outline-variant opacity-60">
                    <x-icon name="chevron-left" class="h-4 w-4" />
                    <span class="hidden sm:inline">Sebelumnya</span>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya" class="inline-flex h-10 items-center justify-center gap-1 rounded border border-outline-variant bg-surface-container-lowest px-3 font-label text-label-lg text-on-surface transition-colors hover:border-primary hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                    <x-icon name="chevron-left" class="h-4 w-4" />
                    <span class="hidden sm:inline">Sebelumnya</span>
                </a>
            @endif

            {{-- Nomor halaman (desktop) --}}
            <div class="hidden items-center gap-1 sm:flex">
                @if ($start > 1)
                    <a href="{{ $paginator->url(1) }}" aria-label="Halaman 1" class="inline-flex h-10 w-10 items-center justify-center rounded border border-outline-variant bg-surface-container-lowest font-mono text-mono-sm font-medium text-on-surface transition-colors hover:border-primary hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">1</a>
                    @if ($start > 2)
                        <span class="inline-flex h-10 w-6 items-center justify-center text-on-surface-variant" aria-hidden="true">…</span>
                    @endif
                @endif

                @foreach ($paginator->getUrlRange($start, $end) as $page => $url)
                    @if ($page === $current)
                        <span aria-current="page" class="inline-flex h-10 w-10 items-center justify-center rounded bg-primary font-mono text-mono-sm font-medium text-on-primary">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" aria-label="Halaman {{ $page }}" class="inline-flex h-10 w-10 items-center justify-center rounded border border-outline-variant bg-surface-container-lowest font-mono text-mono-sm font-medium text-on-surface transition-colors hover:border-primary hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">{{ $page }}</a>
                    @endif
                @endforeach

                @if ($end < $last)
                    @if ($end < $last - 1)
                        <span class="inline-flex h-10 w-6 items-center justify-center text-on-surface-variant" aria-hidden="true">…</span>
                    @endif
                    <a href="{{ $paginator->url($last) }}" aria-label="Halaman {{ $last }}" class="inline-flex h-10 w-10 items-center justify-center rounded border border-outline-variant bg-surface-container-lowest font-mono text-mono-sm font-medium text-on-surface transition-colors hover:border-primary hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">{{ $last }}</a>
                @endif
            </div>

            {{-- Indikator ringkas (mobile) --}}
            <span class="inline-flex h-10 items-center justify-center rounded border border-outline-variant bg-surface-container-lowest px-3 font-mono text-mono-sm font-medium text-on-surface sm:hidden">
                {{ $current }} / {{ $last }}
            </span>

            {{-- Berikutnya --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya" class="inline-flex h-10 items-center justify-center gap-1 rounded border border-outline-variant bg-surface-container-lowest px-3 font-label text-label-lg text-on-surface transition-colors hover:border-primary hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                    <span class="hidden sm:inline">Berikutnya</span>
                    <x-icon name="chevron-right" class="h-4 w-4" />
                </a>
            @else
                <span aria-disabled="true" aria-label="Halaman berikutnya" class="inline-flex h-10 items-center justify-center gap-1 rounded border border-outline-variant bg-surface-container-lowest px-3 font-label text-label-lg text-outline-variant opacity-60">
                    <span class="hidden sm:inline">Berikutnya</span>
                    <x-icon name="chevron-right" class="h-4 w-4" />
                </span>
            @endif
        </div>
    </nav>
@endif
