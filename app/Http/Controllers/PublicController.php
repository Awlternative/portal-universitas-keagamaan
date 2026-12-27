<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\ReligiousEvent;
use App\Models\StudyProgram;
use Carbon\CarbonInterface;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PublicController extends Controller
{
    public const CATEGORIES = ReligiousEvent::CATEGORIES;

    public const STATUSES = ReligiousEvent::STATUSES;

    /**
     * Beranda publik (/).
     */
    public function home(): View
    {
        $upcomingEvents = ReligiousEvent::query()
            ->where('status', 'terjadwal')
            ->orderBy('event_date')
            ->orderBy('start_time')
            ->limit(3)
            ->get()
            ->map(fn (ReligiousEvent $event): array => $this->decorateEvent($event))
            ->all();

        $news = News::query()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get()
            ->map(fn (News $item): array => $this->decorateNews($item))
            ->all();

        $announcements = Announcement::query()
            ->activePublic()
            ->orderByDesc('start_date')
            ->orderByDesc('id')
            ->limit(3)
            ->get()
            ->map(fn (Announcement $item): array => $this->decorateAnnouncement($item))
            ->all();

        $studyPrograms = StudyProgram::query()
            ->orderBy('id')
            ->limit(3)
            ->get()
            ->map(fn (StudyProgram $item): array => $this->decorateProgram($item))
            ->all();

        $facilities = Facility::query()
            ->orderBy('id')
            ->limit(3)
            ->get()
            ->map(fn (Facility $item): array => $this->decorateFacility($item))
            ->all();

        return view('home', [
            'upcomingEvents' => $upcomingEvents,
            'news' => $news,
            'announcements' => $announcements,
            'studyPrograms' => $studyPrograms,
            'facilities' => $facilities,
        ]);
    }

    /**
     * Daftar Agenda Kajian & Jadwal Kegiatan (/kajian).
     */
    public function eventsIndex(Request $request): View
    {
        $searchInput = $request->query('q', $request->query('search'));
        $search = is_string($searchInput) ? mb_substr(trim($searchInput), 0, 100) : '';

        $categoryInput = $request->query('category');
        $category = is_string($categoryInput) && array_key_exists($categoryInput, self::CATEGORIES)
            ? $categoryInput
            : '';

        $statusInput = $request->query('status');
        $status = is_string($statusInput) && array_key_exists($statusInput, self::STATUSES)
            ? $statusInput
            : '';

        $events = ReligiousEvent::query()
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->when($search !== '', function ($query) use ($search): void {
                $needle = '%'.mb_strtolower($search).'%';
                $query->where(function ($sub) use ($needle): void {
                    $sub->whereRaw('LOWER(title) LIKE ?', [$needle])
                        ->orWhereRaw('LOWER(speaker) LIKE ?', [$needle]);
                });
            })
            ->orderedUpcomingFirst()
            ->paginate(9)
            ->withQueryString()
            ->through(fn (ReligiousEvent $event): array => $this->decorateEvent($event));

        return view('events.index', [
            'events' => $events,
            'search' => $search,
            'category' => $category,
            'status' => $status,
            'categories' => self::CATEGORIES,
            'statuses' => self::STATUSES,
        ]);
    }

    /**
     * Detail Agenda Kajian berdasarkan slug (/kajian/{slug}).
     */
    public function eventsShow(string $slug): View
    {
        $event = ReligiousEvent::query()
            ->where('slug', $slug)
            ->firstOrFail();

        return view('events.show', [
            'event' => $this->decorateEvent($event),
        ]);
    }

    /**
     * Daftar Berita kampus (/berita).
     */
    public function newsIndex(): View
    {
        $news = News::query()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(6)
            ->withQueryString()
            ->through(fn (News $item): array => $this->decorateNews($item));

        return view('news.index', [
            'news' => $news,
        ]);
    }

    /**
     * Detail Berita berdasarkan slug (/berita/{slug}).
     */
    public function newsShow(string $slug): View
    {
        $article = News::query()
            ->where('slug', $slug)
            ->firstOrFail();

        return view('news.show', [
            'article' => $this->decorateNews($article),
        ]);
    }

    /**
     * Daftar Pengumuman aktif (/pengumuman).
     */
    public function announcementsIndex(): View
    {
        $announcements = Announcement::query()
            ->activePublic()
            ->orderByDesc('start_date')
            ->orderByDesc('id')
            ->paginate(6)
            ->withQueryString()
            ->through(fn (Announcement $item): array => $this->decorateAnnouncement($item));

        return view('announcements.index', [
            'announcements' => $announcements,
        ]);
    }

    /**
     * Detail Pengumuman aktif berdasarkan slug (/pengumuman/{slug}).
     */
    public function announcementsShow(string $slug): View
    {
        $announcement = Announcement::query()
            ->activePublic()
            ->where('slug', $slug)
            ->firstOrFail();

        return view('announcements.show', [
            'announcement' => $this->decorateAnnouncement($announcement),
        ]);
    }

    /**
     * Daftar Program Studi (/program-studi).
     */
    public function programsIndex(): View
    {
        $programs = StudyProgram::query()
            ->orderBy('id')
            ->paginate(6)
            ->withQueryString()
            ->through(fn (StudyProgram $item): array => $this->decorateProgram($item));

        return view('programs.index', [
            'programs' => $programs,
        ]);
    }

    /**
     * Detail Program Studi berdasarkan slug (/program-studi/{slug}).
     */
    public function programsShow(string $slug): View
    {
        $program = StudyProgram::query()
            ->where('slug', $slug)
            ->firstOrFail();

        return view('programs.show', [
            'program' => $this->decorateProgram($program),
        ]);
    }

    /**
     * Daftar Fasilitas Kampus (/fasilitas).
     */
    public function facilitiesIndex(): View
    {
        $facilities = Facility::query()
            ->orderBy('id')
            ->paginate(6)
            ->withQueryString()
            ->through(fn (Facility $item): array => $this->decorateFacility($item));

        return view('facilities.index', [
            'facilities' => $facilities,
        ]);
    }

    /**
     * Detail Fasilitas Kampus berdasarkan slug (/fasilitas/{slug}).
     */
    public function facilitiesShow(string $slug): View
    {
        $facility = Facility::query()
            ->where('slug', $slug)
            ->firstOrFail();

        return view('facilities.show', [
            'facility' => $this->decorateFacility($facility),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function decorateEvent(ReligiousEvent $event): array
    {
        return [
            'id' => $event->id,
            'title' => $event->title,
            'slug' => $event->slug,
            'speaker' => $event->speaker,
            'category' => $event->category,
            'category_label' => $event->categoryLabel(),
            'event_date' => $event->event_date,
            'start_time' => $event->start_time,
            'end_time' => $event->end_time,
            'location' => $event->location,
            'description' => $event->description,
            'poster_path' => $event->poster_path,
            'poster_url' => $event->posterUrl(),
            'status' => $event->status,
            'date_label' => $event->event_date ? $this->formatTanggal($event->event_date) : '-',
            'date_day_label' => $event->event_date ? $this->formatTanggal($event->event_date, true) : '-',
            'time_label' => $this->labelWaktu($event->start_time, $event->end_time),
            'excerpt' => $this->excerptFrom($event->description, 150),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function decorateNews(News $item): array
    {
        $date = $item->published_at ?? $item->created_at;

        return [
            'id' => $item->id,
            'title' => $item->title,
            'slug' => $item->slug,
            'excerpt' => $item->excerpt !== '' ? $item->excerpt : $this->excerptFrom($item->content, 180),
            'content' => $item->content,
            'thumbnail_path' => $item->thumbnail_path,
            'thumbnail_url' => $item->thumbnailUrl(),
            'published_at' => $item->published_at,
            'date_label' => $date ? $this->formatTanggal($date) : 'Baru saja',
            'published_label' => $date ? $this->formatTanggal($date, true) : 'Baru saja',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function decorateAnnouncement(Announcement $item): array
    {
        $excerpt = $this->excerptFrom($item->content, 170);

        if ($item->start_date && $item->end_date) {
            $dateRange = $this->formatTanggal($item->start_date).' – '.$this->formatTanggal($item->end_date);
        } elseif ($item->end_date) {
            $dateRange = 'Berlaku hingga '.$this->formatTanggal($item->end_date);
        } elseif ($item->start_date) {
            $dateRange = 'Berlaku mulai '.$this->formatTanggal($item->start_date);
        } else {
            $dateRange = 'Tanpa batas waktu';
        }

        return [
            'id' => $item->id,
            'title' => $item->title,
            'slug' => $item->slug,
            'content' => $item->content,
            'start_date' => $item->start_date,
            'end_date' => $item->end_date,
            'is_active' => $item->is_active,
            'excerpt' => $excerpt,
            'summary' => $excerpt,
            'start_date_label' => $item->start_date
                ? $this->formatTanggal($item->start_date, true)
                : 'Segera diumumkan',
            'end_date_label' => $item->end_date
                ? $this->formatTanggal($item->end_date, true)
                : 'Tanpa batas waktu',
            'valid_until_label' => $item->end_date
                ? 'Berlaku s.d. '.$this->formatTanggal($item->end_date)
                : 'Tanpa batas waktu',
            'date_range_label' => $dateRange,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function decorateProgram(StudyProgram $item): array
    {
        $degreeDefaults = [
            'D3' => ['title' => 'Ahli Madya (A.Md.)', 'duration' => '6 Semester (3 Tahun)'],
            'D4' => ['title' => 'Sarjana Terapan (S.Tr.)', 'duration' => '8 Semester (4 Tahun)'],
            'S1' => ['title' => 'Sarjana (S1)', 'duration' => '8 Semester (4 Tahun)'],
            'S2' => ['title' => 'Magister (S2)', 'duration' => '4 Semester (2 Tahun)'],
            'S3' => ['title' => 'Doktor (S3)', 'duration' => '6 Semester (3 Tahun)'],
        ];

        $meta = $degreeDefaults[$item->degree] ?? ['title' => $item->degree, 'duration' => null];
        $lowerName = Str::lower($item->name.' '.$item->faculty);

        $icon = match (true) {
            Str::contains($lowerName, ['informatika', 'sistem informasi', 'komputer', 'teknologi']) => 'computer-desktop',
            Str::contains($lowerName, ['ekonomi', 'perbankan', 'bisnis', 'syariah']) && ! Str::contains($lowerName, 'hukum') => 'building-library',
            Str::contains($lowerName, ['hukum']) => 'shield-check',
            Str::contains($lowerName, ['komunikasi', 'penyiaran', 'dakwah']) => 'megaphone',
            Str::contains($lowerName, ['madrasah', 'guru', 'pgmi']) => 'book-open',
            Str::contains($lowerName, ['manajemen']) => 'users',
            default => 'academic-cap',
        };

        return [
            'id' => $item->id,
            'name' => $item->name,
            'slug' => $item->slug,
            'faculty' => $item->faculty,
            'degree' => $item->degree,
            'accreditation' => $item->accreditation,
            'degree_title' => $meta['title'],
            'duration' => $meta['duration'],
            'description' => $item->description,
            'image_path' => $item->image_path,
            'image_url' => $item->imageUrl(),
            'icon' => $icon,
            'excerpt' => $this->excerptFrom($item->description, 165),
            'prospects' => [],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function decorateFacility(Facility $item): array
    {
        return [
            'id' => $item->id,
            'name' => $item->name,
            'slug' => $item->slug,
            'description' => $item->description,
            'image_path' => $item->image_path,
            'image_url' => $item->imageUrl(),
            'excerpt' => $this->excerptFrom($item->description, 150),
            'location' => null,
            'hours' => null,
            'features' => [],
        ];
    }

    private function excerptFrom(string $text, int $limit): string
    {
        return Str::limit(preg_replace('/\s+/', ' ', strip_tags($text)) ?? '', $limit, '...', true);
    }

    private function formatTanggal(CarbonInterface $date, bool $withDay = false): string
    {
        $bulan = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];
        $hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

        $tanggal = $date->day.' '.$bulan[$date->month].' '.$date->year;

        return $withDay ? $hari[$date->dayOfWeek].', '.$tanggal : $tanggal;
    }

    private function formatWaktu(?string $time): string
    {
        if (! $time) {
            return '';
        }

        return substr(str_replace(':', '.', $time), 0, 5);
    }

    private function labelWaktu(?string $start, ?string $end): string
    {
        $label = $this->formatWaktu($start);

        if ($end) {
            $label .= '–'.$this->formatWaktu($end);
        }

        return trim($label.' WITA');
    }
}
