@props(['status'])

@php
    $badges = [
        'terjadwal' => [
            'label' => 'Terjadwal',
            'classes' => 'bg-status-scheduled-bg text-status-scheduled-text',
        ],
        'selesai' => [
            'label' => 'Selesai',
            'classes' => 'bg-status-completed-bg text-status-completed-text',
        ],
        'dibatalkan' => [
            'label' => 'Dibatalkan',
            'classes' => 'bg-status-cancelled-bg text-status-cancelled-text',
        ],
    ];

    $badge = $badges[$status] ?? [
        'label' => ucfirst((string) $status),
        'classes' => 'bg-surface-container text-on-surface',
    ];
@endphp

<span role="status" {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 font-label text-label-md ' . $badge['classes']]) }}>
    <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-current" aria-hidden="true"></span>
    <span>{{ $badge['label'] }}</span>
</span>
