@php
    $items = $items ?? [];
@endphp

{{-- ================= BREADCRUMB ================= --}}
<div class="border-b border-outline-variant bg-surface-container-low">
    <div class="page-container py-4">
        <nav aria-label="Breadcrumb">
            <ol class="flex flex-wrap items-center gap-1.5 font-body text-body-md text-on-surface-variant">
                @foreach ($items as $item)
                    @unless ($loop->first)
                        <li aria-hidden="true" @class(['hidden md:block' => $loop->last])>/</li>
                    @endunless
                    <li
                        @if ($loop->last) aria-current="page" @endif
                        @class([
                            'hidden max-w-[16rem] truncate font-label text-label-md text-primary md:block' => $loop->last,
                        ])
                    >
                        @if (! empty($item['url']))
                            <a
                                href="{{ $item['url'] }}"
                                class="rounded-sm transition-colors hover:text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                            >
                                {{ $item['label'] }}
                            </a>
                        @else
                            {{ $item['label'] }}
                        @endif
                    </li>
                @endforeach
            </ol>
        </nav>
    </div>
</div>
