@props(['category'])

@php
    $labels = [
        'kajian' => 'Kajian',
        'seminar' => 'Seminar',
        'peringatan' => 'Peringatan',
        'kegiatan' => 'Kegiatan',
    ];

    $label = $labels[$category] ?? ucfirst((string) $category);
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-full bg-secondary-container px-2.5 py-1 font-label text-label-md text-on-secondary-container']) }}>
    <span class="h-1.5 w-1.5 shrink-0 rotate-45 bg-accent" aria-hidden="true"></span>
    <span>{{ $label }}</span>
</span>
