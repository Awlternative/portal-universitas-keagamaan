@extends('layouts.app')

@section('title', 'Beranda')
@section('meta_description', 'Portal resmi Universitas Muslim Nusantara (UMN), Banjarmasin — Unggul dalam Ilmu, Kokoh dalam Nilai Keagamaan. Temukan agenda kajian, berita, pengumuman, program studi, dan fasilitas kampus.')

@section('content')
    {{-- ================= HERO ================= --}}
    <section class="relative overflow-hidden border-b border-outline-variant bg-surface" aria-labelledby="hero-heading">
        <div class="pattern-arches pointer-events-none absolute inset-0 opacity-70" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-primary-container/50 blur-3xl" aria-hidden="true"></div>

        <div class="page-container relative grid grid-cols-1 items-center gap-10 py-10 md:py-16 lg:grid-cols-12 lg:gap-12 lg:py-20">
            <div class="lg:col-span-6">
                <p class="inline-flex items-center gap-2 rounded-full border border-outline-variant bg-surface-container-lowest px-3 py-1.5 font-label text-label-md uppercase tracking-[0.12em] text-primary">
                    <span class="h-1.5 w-1.5 rounded-full bg-accent" aria-hidden="true"></span>
                    Portal Resmi Universitas
                </p>

                <h1 id="hero-heading" class="mt-5 font-display text-[30px] font-bold leading-[36px] tracking-[-0.25px] text-on-surface md:text-display-lg">
                    Unggul dalam Ilmu,<br>
                    <span class="text-primary">Kokoh dalam Nilai</span><br>
                    Keagamaan
                </h1>

                <p class="mt-5 max-w-xl font-body text-body-lg text-on-surface-variant">
                    Universitas Muslim Nusantara (UMN) di Banjarmasin adalah perguruan tinggi berbasis keagamaan
                    yang memadukan keunggulan akademik dengan nilai-nilai keislaman untuk melahirkan generasi
                    cendekiawan yang berakhlak mulia dan berdaya saing.
                </p>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a
                        href="{{ route('events.index') }}"
                        class="inline-flex w-full items-center justify-center gap-2 rounded bg-primary px-gutter-lg py-3 font-label text-label-lg text-on-primary transition-colors hover:bg-primary/90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary sm:w-auto"
                    >
                        <x-icon name="calendar-days" class="h-5 w-5" />
                        <span>Lihat Agenda Kajian</span>
                    </a>
                    <a
                        href="#program-studi"
                        class="inline-flex w-full items-center justify-center gap-2 rounded border border-primary bg-surface-container-lowest px-gutter-lg py-3 font-label text-label-lg text-primary transition-colors hover:bg-surface-container-low focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary sm:w-auto"
                    >
                        <x-icon name="academic-cap" class="h-5 w-5" />
                        <span>Jelajahi Program Studi</span>
                    </a>
                </div>

                <ul class="mt-8 flex flex-wrap items-center gap-x-5 gap-y-2 font-body text-body-md text-on-surface-variant">
                    <li class="inline-flex items-center gap-1.5">
                        <x-icon name="check-circle" class="h-4 w-4 text-primary" />
                        Kampus Islami
                    </li>
                    <li class="inline-flex items-center gap-1.5">
                        <x-icon name="check-circle" class="h-4 w-4 text-primary" />
                        Program Studi Terakreditasi
                    </li>
                    <li class="inline-flex items-center gap-1.5">
                        <x-icon name="check-circle" class="h-4 w-4 text-primary" />
                        Banjarmasin, Kalsel
                    </li>
                </ul>
            </div>

            <div class="relative lg:col-span-6">
                <div class="relative overflow-hidden rounded-lg border border-outline-variant bg-surface-container-low">
                    <img
                        src="{{ asset('images/hero-umn.svg') }}"
                        alt="Ilustrasi masjid dan gedung kampus Universitas Muslim Nusantara"
                        width="720"
                        height="560"
                        class="aspect-[4/3] w-full object-cover"
                        loading="eager"
                    >
                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-primary/75 via-primary/10 to-transparent" aria-hidden="true"></div>

                    <div class="absolute inset-x-4 bottom-4 sm:inset-x-6 sm:bottom-6">
                        <div class="rounded-md border border-on-primary/15 bg-primary/90 p-4 backdrop-blur-sm sm:p-5">
                            <p class="font-label text-label-md uppercase tracking-[0.14em] text-accent">Kampus UMN</p>
                            <p class="mt-1 font-display text-headline-sm font-semibold text-on-primary">
                                Ruang tumbuh ilmu, iman, dan amal.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Aksen emas arsitektural --}}
                <div class="pointer-events-none absolute -bottom-3 -left-3 hidden h-28 w-28 rounded-bl-lg border-b-2 border-l-2 border-accent lg:block" aria-hidden="true"></div>
                <div class="pointer-events-none absolute -right-3 -top-3 hidden h-24 w-24 rounded-tr-lg border-r-2 border-t-2 border-accent lg:block" aria-hidden="true"></div>
            </div>
        </div>
    </section>

    {{-- ================= SAMBUTAN PIMPINAN ================= --}}
    <section class="bg-surface py-10 md:py-section" aria-labelledby="sambutan-heading">
        <div class="page-container grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-12">
            <div class="lg:col-span-5">
                <div class="relative mx-auto max-w-sm lg:max-w-none">
                    <div class="pointer-events-none absolute -left-3 -top-3 h-24 w-24 rounded-tl-md border-l-2 border-t-2 border-accent" aria-hidden="true"></div>
                    <div class="pointer-events-none absolute -bottom-3 -right-3 h-24 w-24 rounded-br-md border-b-2 border-r-2 border-accent" aria-hidden="true"></div>
                    <img
                        src="{{ asset('images/pimpinan.svg') }}"
                        alt="Ilustrasi Mohammad Habibie, Rektor Universitas Muslim Nusantara"
                        width="480"
                        height="560"
                        class="relative aspect-[4/5] w-full rounded-md border border-outline-variant object-cover"
                        loading="lazy"
                    >
                </div>
            </div>

            <div class="lg:col-span-7">
                <p class="font-label text-label-md uppercase tracking-[0.14em] text-secondary">Sambutan Pimpinan</p>
                <h2 id="sambutan-heading" class="mt-2 font-display text-[26px] font-semibold leading-[32px] text-on-surface md:text-display-md">
                    Membangun Cendekiawan Muslim yang Berakhlak Mulia
                </h2>

                <div class="mt-5 space-y-4 font-body text-body-lg text-on-surface-variant">
                    <p>
                        Assalamu'alaikum warahmatullahi wabarakatuh. Selamat datang di portal resmi Universitas Muslim
                        Nusantara. Kami hadir untuk menyatukan semangat keilmuan yang kritis dengan penghayatan nilai-nilai
                        keislaman yang mendalam.
                    </p>
                    <p>
                        Melalui pembelajaran, penelitian, dan pengabdian yang berlandaskan akhlak, kami berkomitmen
                        menyiapkan lulusan yang kompeten, amanah, serta memberi manfaat nyata bagi umat dan bangsa.
                    </p>
                </div>

                <div class="mt-6 border-l-2 border-accent pl-4">
                    <p class="font-display text-title-lg font-bold text-primary">Mohammad Habibie</p>
                    <p class="mt-0.5 font-label text-label-md uppercase tracking-[0.1em] text-secondary">
                        Rektor Universitas Muslim Nusantara
                    </p>
                </div>

                <a
                    href="#visi-misi"
                    class="mt-6 inline-flex items-center gap-2 rounded-sm font-label text-label-lg text-primary transition-colors hover:text-secondary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                >
                    <span>Kenali Visi &amp; Misi Kami</span>
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </a>
            </div>
        </div>
    </section>

    {{-- ================= VISI & MISI ================= --}}
    <section id="visi-misi" class="border-y border-outline-variant bg-surface-container-low py-10 md:py-section" aria-labelledby="visi-misi-heading">
        <div class="page-container">
            <div class="max-w-2xl">
                <p class="font-label text-label-md uppercase tracking-[0.14em] text-secondary">Arah Institusi</p>
                <h2 id="visi-misi-heading" class="mt-2 font-display text-[26px] font-semibold leading-[32px] text-on-surface md:text-display-md">
                    Visi &amp; Misi
                </h2>
                <p class="mt-3 font-body text-body-lg text-on-surface-variant">
                    Landasan arah pengembangan Universitas Muslim Nusantara dalam memadukan keunggulan akademik
                    dan nilai-nilai keislaman.
                </p>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-12">
                <article class="relative overflow-hidden rounded-md bg-primary p-6 text-on-primary md:p-8 lg:col-span-5">
                    <div class="pattern-gold pointer-events-none absolute inset-0 opacity-60" aria-hidden="true"></div>
                    <div class="relative">
                        <span class="inline-flex h-11 w-11 items-center justify-center rounded bg-on-primary/10 text-accent">
                            <x-icon name="sparkles" class="h-6 w-6" />
                        </span>
                        <h3 class="mt-5 font-display text-headline-md font-semibold text-on-primary">Visi Universitas</h3>
                        <p class="mt-3 font-body text-body-lg leading-relaxed text-surface-container-low">
                            Menjadi pusat unggulan pendidikan tinggi yang memadukan ilmu pengetahuan modern dan
                            nilai-nilai keislaman di Nusantara.
                        </p>
                        <span class="mt-6 block h-0.5 w-12 rounded-full bg-accent" aria-hidden="true"></span>
                    </div>
                </article>

                <article class="rounded-md border border-outline-variant bg-surface-container-lowest p-6 md:p-8 lg:col-span-7">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded bg-surface-container-low text-primary">
                            <x-icon name="check-circle" class="h-6 w-6" />
                        </span>
                        <h3 class="font-display text-headline-md font-semibold text-on-surface">Misi Universitas</h3>
                    </div>

                    <ul class="mt-5 space-y-4">
                        @foreach ([
                            'Menyelenggarakan pendidikan tinggi yang bermutu, inovatif, dan berorientasi pada kebutuhan umat serta bangsa.',
                            'Mengembangkan penelitian dan publikasi ilmiah yang bermanfaat bagi kemajuan ilmu dan peradaban Islam.',
                            'Melaksanakan pengabdian kepada masyarakat berbasis nilai keagamaan dan kearifan lokal Nusantara.',
                            'Membina karakter mahasiswa dan civitas akademika yang berakhlak mulia, disiplin, dan berwawasan global.',
                        ] as $index => $misi)
                            <li class="flex items-start gap-3">
                                <span class="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-primary-container font-mono text-mono-sm font-medium text-on-primary-container">
                                    {{ $index + 1 }}
                                </span>
                                <span class="font-body text-body-md text-on-surface">{{ $misi }}</span>
                            </li>
                        @endforeach
                    </ul>
                </article>
            </div>
        </div>
    </section>

    {{-- ================= AGENDA KAJIAN TERDEKAT ================= --}}
    <section id="agenda" class="bg-surface py-10 md:py-section" aria-labelledby="agenda-terdekat-heading">
        <div class="page-container">
            <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                <div class="max-w-2xl">
                    <p class="font-label text-label-md uppercase tracking-[0.14em] text-secondary">Modul Keagamaan</p>
                    <h2 id="agenda-terdekat-heading" class="mt-2 font-display text-[26px] font-semibold leading-[32px] text-on-surface md:text-display-md">
                        Agenda Kajian Terdekat
                    </h2>
                    <p class="mt-3 font-body text-body-lg text-on-surface-variant">
                        Ikuti kajian rutin, seminar, peringatan hari besar Islam, dan kegiatan keislaman terdekat
                        di Universitas Muslim Nusantara.
                    </p>
                </div>
                <a
                    href="{{ route('events.index') }}"
                    class="inline-flex w-fit items-center gap-2 rounded-sm font-label text-label-lg text-primary transition-colors hover:text-secondary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                >
                    <span>Lihat Semua Agenda</span>
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </a>
            </div>

            @if (count($upcomingEvents) > 0)
                <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($upcomingEvents as $event)
                        <x-event-card :event="$event" />
                    @endforeach
                </div>
            @else
                <div class="mt-8 rounded-md border border-outline-variant bg-surface-container-lowest px-6 py-10 text-center">
                    <p class="font-display text-headline-sm font-semibold text-on-surface">Belum ada agenda terjadwal terdekat.</p>
                    <p class="mt-2 font-body text-body-md text-on-surface-variant">Silakan kunjungi halaman Agenda Kajian untuk melihat seluruh jadwal kegiatan.</p>
                </div>
            @endif
        </div>
    </section>

    {{-- ================= BERITA & PENGUMUMAN ================= --}}
    <section class="border-y border-outline-variant bg-surface-container-low py-10 md:py-section" aria-labelledby="informasi-heading">
        <div class="page-container">
            <div class="max-w-2xl">
                <p class="font-label text-label-md uppercase tracking-[0.14em] text-secondary">Informasi Terkini</p>
                <h2 id="informasi-heading" class="mt-2 font-display text-[26px] font-semibold leading-[32px] text-on-surface md:text-display-md">
                    Berita &amp; Pengumuman
                </h2>
                <p class="mt-3 font-body text-body-lg text-on-surface-variant">
                    Ikuti perkembangan terbaru seputar kegiatan akademik, prestasi mahasiswa, dan informasi resmi kampus.
                </p>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-2">
                {{-- Berita Terbaru --}}
                <article class="rounded-md border border-outline-variant bg-surface-container-lowest p-5 md:p-6">
                    <div class="flex items-center justify-between gap-3 border-b border-outline-variant pb-4">
                        <h3 class="flex items-center gap-2 font-display text-headline-sm font-semibold text-on-surface">
                            <x-icon name="newspaper" class="h-5 w-5 text-primary" />
                            Berita Terbaru
                        </h3>
                        <a
                            href="{{ route('news.index') }}"
                            class="inline-flex shrink-0 items-center gap-1.5 rounded-sm font-label text-label-md text-primary transition-colors hover:text-secondary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                        >
                            Lihat semua
                            <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                        </a>
                    </div>

                    <ul class="divide-y divide-outline-variant">
                        @foreach ($news as $item)
                            <li class="py-4 first:pt-4 last:pb-0">
                                <p class="font-label text-label-sm uppercase tracking-[0.08em] text-secondary">{{ $item['date_label'] }}</p>
                                <h4 class="mt-1.5 font-display text-headline-sm font-semibold text-on-surface">
                                    <a
                                        href="{{ route('news.show', $item['slug']) }}"
                                        class="rounded-sm transition-colors hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
                                    >
                                        {{ $item['title'] }}
                                    </a>
                                </h4>
                                <p class="mt-1.5 font-body text-body-md text-on-surface-variant">{{ $item['excerpt'] }}</p>
                                <a
                                    href="{{ route('news.show', $item['slug']) }}"
                                    class="mt-2 inline-flex items-center gap-1.5 rounded-sm font-label text-label-md text-primary transition-colors hover:text-secondary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                                >
                                    Baca Selengkapnya
                                    <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </article>

                {{-- Pengumuman Aktif --}}
                <article class="rounded-md border border-outline-variant bg-surface-container-lowest p-5 md:p-6">
                    <div class="flex items-center justify-between gap-3 border-b border-outline-variant pb-4">
                        <h3 class="flex items-center gap-2 font-display text-headline-sm font-semibold text-on-surface">
                            <x-icon name="megaphone" class="h-5 w-5 text-primary" />
                            Pengumuman Aktif
                        </h3>
                        <a
                            href="{{ route('announcements.index') }}"
                            class="inline-flex shrink-0 items-center gap-1.5 rounded-sm font-label text-label-md text-primary transition-colors hover:text-secondary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                        >
                            Lihat semua
                            <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                        </a>
                    </div>

                    <ul class="divide-y divide-outline-variant">
                        @foreach ($announcements as $item)
                            <li class="py-4 first:pt-4 last:pb-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-status-scheduled-bg px-2.5 py-1 font-label text-label-sm text-status-scheduled-text">
                                        <span class="h-1.5 w-1.5 rounded-full bg-current" aria-hidden="true"></span>
                                        Aktif
                                    </span>
                                    <span class="font-label text-label-sm text-secondary">{{ $item['date_range_label'] }}</span>
                                </div>
                                <h4 class="mt-1.5 font-display text-headline-sm font-semibold text-on-surface">
                                    <a
                                        href="{{ route('announcements.show', $item['slug']) }}"
                                        class="rounded-sm transition-colors hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
                                    >
                                        {{ $item['title'] }}
                                    </a>
                                </h4>
                                <p class="mt-1.5 font-body text-body-md text-on-surface-variant">{{ $item['summary'] }}</p>
                            </li>
                        @endforeach
                    </ul>
                </article>
            </div>
        </div>
    </section>

    {{-- ================= PROGRAM STUDI ================= --}}
    <section id="program-studi" class="bg-surface py-10 md:py-section" aria-labelledby="program-studi-heading">
        <div class="page-container">
            <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                <div class="max-w-2xl">
                    <p class="font-label text-label-md uppercase tracking-[0.14em] text-secondary">Pendidikan</p>
                    <h2 id="program-studi-heading" class="mt-2 font-display text-[26px] font-semibold leading-[32px] text-on-surface md:text-display-md">
                        Program Studi Unggulan
                    </h2>
                    <p class="mt-3 font-body text-body-lg text-on-surface-variant">
                        Program studi yang dirancang untuk menjawab kebutuhan dunia kerja dan pengembangan keilmuan keislaman.
                    </p>
                </div>
                <a
                    href="{{ route('programs.index') }}"
                    class="inline-flex w-fit items-center gap-2 rounded-sm font-label text-label-lg text-primary transition-colors hover:text-secondary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                >
                    <span>Jelajahi Program Studi</span>
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </a>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-3">
                @foreach ($studyPrograms as $program)
                    <article class="flex h-full flex-col rounded-md border border-outline-variant bg-surface-container-lowest p-5 transition-colors hover:border-primary md:p-6">
                        <div class="flex items-start justify-between gap-3">
                            <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded bg-surface-container-low text-primary">
                                <x-icon :name="$program['icon']" class="h-6 w-6" />
                            </span>
                            <div class="flex flex-wrap justify-end gap-1.5">
                                <span class="inline-flex rounded-full bg-primary-container px-2.5 py-1 font-label text-label-md text-on-primary-container">
                                    {{ $program['degree'] }}
                                </span>
                                @if (! empty($program['accreditation']))
                                    <span class="inline-flex rounded-full bg-secondary-container px-2.5 py-1 font-label text-label-md text-on-secondary-container">
                                        Akreditasi {{ $program['accreditation'] }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <h3 class="mt-4 font-display text-headline-sm font-semibold text-on-surface">{{ $program['name'] }}</h3>
                        <p class="mt-1 font-label text-label-md text-secondary">{{ $program['faculty'] }}</p>
                        <p class="mt-3 font-body text-body-md text-on-surface-variant">{{ $program['excerpt'] }}</p>

                        <a
                            href="{{ route('programs.show', $program['slug']) }}"
                            class="mt-auto inline-flex items-center gap-1.5 pt-5 font-label text-label-lg text-primary transition-colors hover:text-secondary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                        >
                            Lihat Program Studi
                            <x-icon name="arrow-right" class="h-4 w-4" />
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================= FASILITAS KAMPUS ================= --}}
    <section id="fasilitas" class="border-t border-outline-variant bg-surface-container-low py-10 md:py-section" aria-labelledby="fasilitas-heading">
        <div class="page-container">
            <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                <div class="max-w-2xl">
                    <p class="font-label text-label-md uppercase tracking-[0.14em] text-secondary">Sarana Kampus</p>
                    <h2 id="fasilitas-heading" class="mt-2 font-display text-[26px] font-semibold leading-[32px] text-on-surface md:text-display-md">
                        Fasilitas Kampus
                    </h2>
                    <p class="mt-3 font-body text-body-lg text-on-surface-variant">
                        Lingkungan belajar yang nyaman dan lengkap untuk mendukung kegiatan akademik serta spiritual mahasiswa.
                    </p>
                </div>
                <a
                    href="{{ route('facilities.index') }}"
                    class="inline-flex w-fit items-center gap-2 rounded-sm font-label text-label-lg text-primary transition-colors hover:text-secondary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                >
                    <span>Lihat Semua Fasilitas</span>
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </a>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-3">
                @foreach ($facilities as $facility)
                    <article class="group flex h-full flex-col overflow-hidden rounded-md border border-outline-variant bg-surface-container-lowest transition-colors hover:border-primary">
                        <div class="aspect-[16/10] overflow-hidden bg-surface-container-low">
                            @if ($facility['image_url'])
                                <img
                                    src="{{ $facility['image_url'] }}"
                                    alt="Fasilitas {{ $facility['name'] }} Universitas Muslim Nusantara"
                                    width="800"
                                    height="500"
                                    class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.03]"
                                    loading="lazy"
                                >
                            @else
                                <div class="flex h-full w-full items-center justify-center text-primary">
                                    <x-icon name="building-library" class="h-10 w-10" />
                                </div>
                            @endif
                        </div>
                        <div class="flex flex-1 flex-col gap-2 p-5 md:p-6">
                            <h3 class="font-display text-headline-sm font-semibold text-on-surface">{{ $facility['name'] }}</h3>
                            <p class="font-body text-body-md text-on-surface-variant">{{ $facility['excerpt'] }}</p>
                            <a
                                href="{{ route('facilities.show', $facility['slug']) }}"
                                class="mt-auto inline-flex items-center gap-1.5 pt-4 font-label text-label-lg text-primary transition-colors hover:text-secondary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                            >
                                Lihat Fasilitas
                                <x-icon name="arrow-right" class="h-4 w-4" />
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
