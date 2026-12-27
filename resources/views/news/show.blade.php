@extends('layouts.app')

@section('title', $article['title'])
@section('meta_description', $article['excerpt'])

@section('content')
    @include('partials.breadcrumb', ['items' => [
        ['label' => 'Beranda', 'url' => route('home')],
        ['label' => 'Berita', 'url' => route('news.index')],
        ['label' => $article['title']],
    ]])

    {{-- ================= DETAIL BERITA ================= --}}
    <article class="bg-surface py-8 md:py-12">
        <div class="page-container">
            <div class="mx-auto max-w-3xl">
                <div class="flex flex-wrap items-center gap-2.5">
                    <span class="inline-flex rounded-full bg-secondary-container px-2.5 py-1 font-label text-label-md text-on-secondary-container">
                        {{ $article['category_label'] ?? 'Berita Kampus' }}
                    </span>
                    <span class="inline-flex items-center gap-1.5 font-body text-body-md text-on-surface-variant">
                        <x-icon name="calendar-days" class="h-4 w-4" />
                        {{ $article['published_label'] }}
                    </span>
                </div>

                <h1 class="mt-4 font-display text-[26px] font-semibold leading-[32px] tracking-[-0.25px] text-on-surface md:text-display-md md:leading-[42px]">
                    {{ $article['title'] }}
                </h1>

                <p class="mt-4 font-body text-body-lg text-on-surface-variant">
                    {{ $article['excerpt'] }}
                </p>

                @if ($article['thumbnail_url'])
                    <figure class="mt-6 overflow-hidden rounded-md border border-outline-variant bg-surface-container-low">
                        <img
                            src="{{ $article['thumbnail_url'] }}"
                            alt="Ilustrasi berita {{ $article['title'] }}"
                            width="800"
                            height="500"
                            class="aspect-[16/10] w-full object-cover"
                        >
                    </figure>
                @endif

                <div class="mt-8 max-w-prose space-y-4 font-body text-body-lg leading-[28px] text-on-surface">
                    @foreach (preg_split('/\n\s*\n/', trim($article['content'])) as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>

                <div class="mt-8 flex flex-col gap-3 border-t border-outline-variant pt-6 sm:flex-row">
                    <a
                        href="{{ route('news.index') }}"
                        class="inline-flex w-full items-center justify-center gap-2 rounded bg-primary px-gutter-lg py-3 font-label text-label-lg text-on-primary transition-colors hover:bg-primary/90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary sm:w-auto"
                    >
                        <x-icon name="arrow-left" class="h-4 w-4" />
                        <span>Kembali ke Daftar Berita</span>
                    </a>
                    <a
                        href="{{ route('events.index') }}"
                        class="inline-flex w-full items-center justify-center gap-2 rounded border border-outline-variant bg-surface-container-lowest px-gutter-lg py-3 font-label text-label-lg text-primary transition-colors hover:border-primary hover:bg-surface-container-low focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary sm:w-auto"
                    >
                        <span>Lihat Agenda Kajian</span>
                    </a>
                </div>
            </div>
        </div>
    </article>
@endsection
