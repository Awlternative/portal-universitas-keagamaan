@php
    $eyebrow = $eyebrow ?? null;
    $currentLabel = $currentLabel ?? $title;
@endphp

{{-- ================= HEADER HALAMAN ================= --}}
<section class="relative overflow-hidden border-b border-outline-variant bg-surface-container-low">
    <div class="pattern-arches pointer-events-none absolute inset-0 opacity-60" aria-hidden="true"></div>
    <div class="page-container relative py-8 md:py-12">
        <nav aria-label="Breadcrumb">
            <ol class="flex flex-wrap items-center gap-1.5 font-body text-body-md text-on-surface-variant">
                <li>
                    <a
                        href="{{ route('home') }}"
                        class="rounded-sm transition-colors hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                    >
                        Beranda
                    </a>
                </li>
                <li aria-hidden="true">/</li>
                <li aria-current="page" class="font-label text-label-md text-primary">{{ $currentLabel }}</li>
            </ol>
        </nav>

        <div class="mt-5 max-w-3xl">
            @if ($eyebrow)
                <p class="inline-flex items-center gap-2 rounded-full border border-outline-variant bg-surface-container-lowest px-3 py-1.5 font-label text-label-md uppercase tracking-[0.12em] text-secondary">
                    <span class="h-1.5 w-1.5 rotate-45 bg-accent" aria-hidden="true"></span>
                    {{ $eyebrow }}
                </p>
            @endif
            <h1 class="mt-4 font-display text-[26px] font-semibold leading-[32px] text-on-surface md:text-display-md">
                {{ $title }}
            </h1>
            <p class="mt-3 font-body text-body-lg text-on-surface-variant">
                {{ $description }}
            </p>
        </div>
    </div>
</section>
