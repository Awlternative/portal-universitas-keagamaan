<?php

namespace Tests\Feature;

use App\Models\News;
use App\Models\ReligiousEvent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SlugUniquenessAndPaginationTest extends TestCase
{
    use RefreshDatabase;

    public function test_duplicate_titles_generate_unique_slugs(): void
    {
        $event1 = ReligiousEvent::query()->create([
            'title' => 'Kajian Rutin Jumat',
            'speaker' => 'Ustaz A',
            'category' => 'kajian',
            'event_date' => now()->addDays(2)->toDateString(),
            'start_time' => '09:00',
            'location' => 'Masjid A',
            'description' => 'Deskripsi 1.',
            'status' => 'terjadwal',
        ]);

        $event2 = ReligiousEvent::query()->create([
            'title' => 'Kajian Rutin Jumat',
            'speaker' => 'Ustaz B',
            'category' => 'kajian',
            'event_date' => now()->addDays(9)->toDateString(),
            'start_time' => '09:00',
            'location' => 'Masjid B',
            'description' => 'Deskripsi 2.',
            'status' => 'terjadwal',
        ]);

        $this->assertSame('kajian-rutin-jumat', $event1->slug);
        $this->assertSame('kajian-rutin-jumat-2', $event2->slug);

        $news1 = News::query()->create([
            'title' => 'Prestasi Mahasiswa UMN',
            'excerpt' => 'Ringkasan 1.',
            'content' => 'Isi 1.',
            'published_at' => now(),
        ]);

        $news2 = News::query()->create([
            'title' => 'Prestasi Mahasiswa UMN',
            'excerpt' => 'Ringkasan 2.',
            'content' => 'Isi 2.',
            'published_at' => now(),
        ]);

        $this->assertSame('prestasi-mahasiswa-umn', $news1->slug);
        $this->assertSame('prestasi-mahasiswa-umn-2', $news2->slug);
    }

    public function test_public_kajian_and_news_lists_are_paginated(): void
    {
        for ($i = 1; $i <= 12; $i++) {
            ReligiousEvent::query()->create([
                'title' => sprintf('Agenda Kajian Ke-%02d', $i),
                'speaker' => 'Penceramah '.$i,
                'category' => 'kajian',
                'event_date' => now()->addDays($i)->toDateString(),
                'start_time' => '09:00',
                'location' => 'Masjid Kampus',
                'description' => 'Deskripsi agenda '.$i,
                'status' => 'terjadwal',
            ]);
        }

        $this->get('/kajian')
            ->assertOk()
            ->assertSee('Agenda Kajian Ke-01')
            ->assertSee('Agenda Kajian Ke-09')
            ->assertDontSee('Agenda Kajian Ke-10');

        $this->get('/kajian?page=2')
            ->assertOk()
            ->assertSee('Agenda Kajian Ke-10')
            ->assertSee('Agenda Kajian Ke-12')
            ->assertDontSee('Agenda Kajian Ke-01');

        for ($i = 1; $i <= 8; $i++) {
            News::query()->create([
                'title' => sprintf('Berita Kampus Ke-%02d', $i),
                'excerpt' => 'Ringkasan berita '.$i,
                'content' => 'Isi lengkap berita '.$i,
                'published_at' => now()->subDays(10 - $i),
            ]);
        }

        $this->get('/berita')
            ->assertOk()
            ->assertSee('Berita Kampus Ke-08')
            ->assertSee('Berita Kampus Ke-03')
            ->assertDontSee('Berita Kampus Ke-02');

        $this->get('/berita?page=2')
            ->assertOk()
            ->assertSee('Berita Kampus Ke-02')
            ->assertSee('Berita Kampus Ke-01');
    }
}
