<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\ReligiousEvent;
use App\Models\StudyProgram;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_home_kajian_and_detail_return_200(): void
    {
        $event = ReligiousEvent::query()->create([
            'title' => 'Kajian Tafsir Tematik',
            'speaker' => 'Dr. H. Ahmad Fauzi',
            'category' => 'kajian',
            'event_date' => now()->addDays(2)->toDateString(),
            'start_time' => '09:00',
            'end_time' => '11:00',
            'location' => 'Masjid Kampus UMN',
            'description' => 'Pembahasan adab menuntut ilmu di era modern.',
            'status' => 'terjadwal',
        ]);

        $news = News::query()->create([
            'title' => 'Berita Peresmian Pusat Studi',
            'excerpt' => 'Ringkasan berita peresmian.',
            'content' => 'Isi lengkap berita peresmian pusat studi UMN.',
            'published_at' => now()->subDay(),
        ]);

        $activeAnnouncement = Announcement::query()->create([
            'title' => 'Pengumuman Pendaftaran Aktif',
            'content' => 'Isi pengumuman aktif.',
            'start_date' => now()->subDay()->toDateString(),
            'end_date' => now()->addDays(10)->toDateString(),
            'is_active' => true,
        ]);

        $inactiveAnnouncement = Announcement::query()->create([
            'title' => 'Pengumuman Nonaktif',
            'content' => 'Seharusnya tidak tampil di publik.',
            'start_date' => now()->subDay()->toDateString(),
            'end_date' => now()->addDays(10)->toDateString(),
            'is_active' => false,
        ]);

        $program = StudyProgram::query()->create([
            'name' => 'Teknik Informatika',
            'faculty' => 'Fakultas Sains dan Teknologi',
            'degree' => 'S1',
            'accreditation' => 'Unggul',
            'description' => 'Deskripsi program studi teknik informatika.',
        ]);

        $facility = Facility::query()->create([
            'name' => 'Masjid Agung Kampus',
            'description' => 'Pusat ibadah dan kajian civitas akademika.',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Universitas Muslim Nusantara')
            ->assertSee($event->title)
            ->assertSee($news->title)
            ->assertSee($activeAnnouncement->title)
            ->assertDontSee($inactiveAnnouncement->title);

        $this->get('/kajian')
            ->assertOk()
            ->assertSee($event->title)
            ->assertSee($event->speaker);

        $this->get('/kajian/'.$event->slug)
            ->assertOk()
            ->assertSee($event->title)
            ->assertSee($event->location);

        $this->get('/berita/'.$news->slug)->assertOk()->assertSee($news->title);
        $this->get('/pengumuman/'.$activeAnnouncement->slug)->assertOk()->assertSee($activeAnnouncement->title);
        $this->get('/pengumuman/'.$inactiveAnnouncement->slug)->assertNotFound();
        $this->get('/program-studi/'.$program->slug)->assertOk()->assertSee($program->name);
        $this->get('/fasilitas/'.$facility->slug)->assertOk()->assertSee($facility->name);
    }

    public function test_kajian_supports_filters_search_and_upcoming_order(): void
    {
        $later = ReligiousEvent::query()->create([
            'title' => 'Seminar Ekonomi Syariah Lanjutan',
            'speaker' => 'Prof. Siti Aminah',
            'category' => 'seminar',
            'event_date' => now()->addDays(10)->toDateString(),
            'start_time' => '09:00',
            'location' => 'Aula Utama',
            'description' => 'Diskusi ekonomi syariah.',
            'status' => 'terjadwal',
        ]);

        $nearest = ReligiousEvent::query()->create([
            'title' => 'Kajian Akhlak Terdekat',
            'speaker' => 'Ustaz Rizky',
            'category' => 'kajian',
            'event_date' => now()->addDays(1)->toDateString(),
            'start_time' => '08:00',
            'location' => 'Masjid Al-Furqan',
            'description' => 'Kajian pagi rutin.',
            'status' => 'terjadwal',
        ]);

        $completed = ReligiousEvent::query()->create([
            'title' => 'Kajian Fiqih Selesai',
            'speaker' => 'Dr. Fauzi',
            'category' => 'kajian',
            'event_date' => now()->subDays(3)->toDateString(),
            'start_time' => '10:00',
            'location' => 'Masjid Al-Furqan',
            'description' => 'Kajian yang sudah selesai.',
            'status' => 'selesai',
        ]);

        $this->get('/kajian')
            ->assertOk()
            ->assertSeeInOrder([$nearest->title, $later->title, $completed->title]);

        $this->get('/kajian?category=seminar&status=terjadwal&q=Siti')
            ->assertOk()
            ->assertSee($later->title)
            ->assertDontSee($nearest->title)
            ->assertDontSee($completed->title);
    }
}
