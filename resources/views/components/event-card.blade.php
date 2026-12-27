@props(['event'])

@php
    $title = data_get($event, 'title');
    $slug = data_get($event, 'slug');
    $speaker = data_get($event, 'speaker');
    $location = data_get($event, 'location');
    $posterUrl = data_get($event, 'poster_url');
    $dateLabel = data_get($event, 'date_label');
    $timeLabel = data_get($event, 'time_label');
    $category = data_get($event, 'category');
    $status = data_get($event, 'status');
    $detailUrl = route('events.show', $slug);
@endphp

<article class="group flex h-full flex-col overflow-hidden rounded-md border border-outline-variant bg-surface-container-lowest transition-colors hover:border-primary">
    {{-- Poster --}}
    <div class="relative aspect-[16/10] w-full overflow-hidden bg-surface-container-low">
        @if ($posterUrl)
            <img
                src="{{ $posterUrl }}"
                alt="Poster {{ $title }}"
                class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.03]"
                loading="lazy"
            >
        @else
            <div class="flex h-full w-full items-center justify-center bg-primary">
                <x-icon name="calendar-days" class="h-12 w-12 text-accent" />
            </div>
        @endif

        <div class="absolute inset-x-3 top-3 flex items-start justify-between gap-2">
            <x-badge-category :category="$category" />
            <x-badge-status :status="$status" />
        </div>
    </div>

    {{-- Isi kartu --}}
    <div class="flex flex-1 flex-col gap-3 p-gutter-lg">
        <div class="flex flex-wrap items-center gap-2">
            <span class="inline-flex items-center gap-1.5 rounded-full bg-surface-container-low px-2.5 py-1 font-label text-label-sm text-primary">
                <x-icon name="calendar-days" class="h-3.5 w-3.5" />
                {{ $dateLabel }}
            </span>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-surface-container-low px-2.5 py-1 font-label text-label-sm text-primary">
                <x-icon name="clock" class="h-3.5 w-3.5" />
                {{ $timeLabel }}
            </span>
        </div>

        <h3 class="font-display text-headline-sm font-semibold text-on-surface">
            <a
                href="{{ $detailUrl }}"
                class="rounded-sm transition-colors hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
            >
                {{ $title }}
            </a>
        </h3>

        <ul class="space-y-2 font-body text-body-md text-on-surface-variant">
            <li class="flex items-start gap-2">
                <x-icon name="microphone" class="mt-0.5 h-4 w-4 shrink-0 text-secondary" />
                <span><span class="sr-only">Penceramah: </span>{{ $speaker }}</span>
            </li>
            <li class="flex items-start gap-2">
                <x-icon name="map-pin" class="mt-0.5 h-4 w-4 shrink-0 text-secondary" />
                <span><span class="sr-only">Lokasi: </span>{{ $location }}</span>
            </li>
        </ul>

        <div class="mt-auto pt-3">
            <a
                href="{{ $detailUrl }}"
                class="inline-flex w-full items-center justify-center gap-2 rounded bg-primary px-gutter-md py-2.5 font-label text-label-lg text-on-primary transition-colors hover:bg-primary/90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
            >
                <span>Lihat Detail</span>
                <x-icon name="arrow-right" class="h-4 w-4" />
            </a>
        </div>
    </div>
</article>
