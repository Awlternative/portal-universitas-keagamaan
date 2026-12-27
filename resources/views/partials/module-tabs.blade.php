@php
    $moduleTabs = [
        ['label' => 'Berita Kampus', 'url' => route('news.index'), 'active' => request()->routeIs('news.*')],
        ['label' => 'Pengumuman', 'url' => route('announcements.index'), 'active' => request()->routeIs('announcements.*')],
        ['label' => 'Program Studi', 'url' => route('programs.index'), 'active' => request()->routeIs('programs.*')],
        ['label' => 'Fasilitas', 'url' => route('facilities.index'), 'active' => request()->routeIs('facilities.*')],
    ];
@endphp

{{-- ================= TAB MODUL INFORMASI ================= --}}
<section class="border-b-2 border-primary bg-surface-container-lowest" aria-label="Navigasi modul informasi">
    <div class="page-container">
        <nav class="-mx-4 overflow-x-auto px-4 md:mx-0 md:px-0" aria-label="Modul informasi kampus">
            <ul class="flex min-w-max items-end gap-1">
                @foreach ($moduleTabs as $tab)
                    <li>
                        <a
                            href="{{ $tab['url'] }}"
                            @if ($tab['active']) aria-current="page" @endif
                            class="block whitespace-nowrap rounded-t border-b-4 px-4 py-3 font-label text-label-lg transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-primary {{ $tab['active'] ? 'border-accent bg-primary text-on-primary' : 'border-transparent text-on-surface-variant hover:bg-surface-container-low hover:text-primary' }}"
                        >
                            {{ $tab['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>
    </div>
</section>
