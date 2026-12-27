<?php

namespace App\Http\Controllers;

use App\Support\PortalContent;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class PublicController extends Controller
{
    public const CATEGORIES = [
        'kajian' => 'Kajian',
        'seminar' => 'Seminar',
        'peringatan' => 'Peringatan',
        'kegiatan' => 'Kegiatan',
    ];

    public const STATUSES = [
        'terjadwal' => 'Terjadwal',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    public const NEWS_CATEGORIES = [
        'akademik' => 'Akademik',
        'prestasi' => 'Prestasi',
        'kegiatan' => 'Kegiatan',
        'kerja-sama' => 'Kerja Sama',
        'pengabdian' => 'Pengabdian',
    ];

    public function __construct(private readonly PortalContent $content) {}

    /**
     * Beranda publik (/).
     */
    public function home(): View
    {
        $events = $this->orderedEvents($this->content->events());

        $upcomingEvents = array_slice(
            array_values(array_filter($events, fn (array $event) => $event['status'] === 'terjadwal')),
            0,
            3
        );

        return view('home', [
            'upcomingEvents' => $upcomingEvents,
            'news' => array_slice($this->orderedNews(), 0, 3),
            'announcements' => array_slice($this->activeAnnouncements(), 0, 3),
            'studyPrograms' => array_slice($this->orderedPrograms(), 0, 3),
            'facilities' => array_slice($this->orderedFacilities(), 0, 3),
        ]);
    }

    /**
     * Daftar Agenda Kajian & Jadwal Kegiatan (/kajian).
     */
    public function eventsIndex(Request $request): View
    {
        $searchInput = $request->query('search');
        $search = is_string($searchInput) ? mb_substr(trim($searchInput), 0, 100) : '';

        $categoryInput = $request->query('category');
        $category = is_string($categoryInput) && array_key_exists($categoryInput, self::CATEGORIES)
            ? $categoryInput
            : '';

        $statusInput = $request->query('status');
        $status = is_string($statusInput) && array_key_exists($statusInput, self::STATUSES)
            ? $statusInput
            : '';

        $events = $this->orderedEvents($this->content->events());

        if ($category !== '') {
            $events = array_values(array_filter($events, fn (array $event) => $event['category'] === $category));
        }

        if ($status !== '') {
            $events = array_values(array_filter($events, fn (array $event) => $event['status'] === $status));
        }

        if ($search !== '') {
            $needle = Str::lower($search);
            $events = array_values(array_filter($events, function (array $event) use ($needle): bool {
                $haystack = Str::lower($event['title'].' '.$event['speaker']);

                return Str::contains($haystack, $needle);
            }));
        }

        return view('events.index', [
            'events' => $this->paginate($request, $events, 9),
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
        $event = null;

        foreach ($this->content->events() as $item) {
            if ($item['slug'] === $slug) {
                $event = $this->decorateEvent($item);
                break;
            }
        }

        abort_if($event === null, 404);

        return view('events.show', [
            'event' => $event,
        ]);
    }

    /**
     * Daftar Berita kampus (/berita).
     */
    public function newsIndex(Request $request): View
    {
        $categoryInput = $request->query('category');
        $category = is_string($categoryInput) && array_key_exists($categoryInput, self::NEWS_CATEGORIES)
            ? $categoryInput
            : '';

        $news = $this->orderedNews();

        if ($category !== '') {
            $news = array_values(array_filter($news, fn (array $item) => $item['category'] === $category));
        }

        return view('news.index', [
            'news' => $this->paginate($request, $news, 6),
            'category' => $category,
            'categories' => self::NEWS_CATEGORIES,
        ]);
    }

    /**
     * Detail Berita berdasarkan slug (/berita/{slug}).
     */
    public function newsShow(string $slug): View
    {
        $article = null;

        foreach ($this->orderedNews() as $item) {
            if ($item['slug'] === $slug) {
                $article = $item;
                break;
            }
        }

        abort_if($article === null, 404);

        return view('news.show', [
            'article' => $article,
        ]);
    }

    /**
     * Daftar Pengumuman aktif (/pengumuman).
     */
    public function announcementsIndex(Request $request): View
    {
        return view('announcements.index', [
            'announcements' => $this->paginate($request, $this->activeAnnouncements(), 6),
        ]);
    }

    /**
     * Detail Pengumuman aktif berdasarkan slug (/pengumuman/{slug}).
     */
    public function announcementsShow(string $slug): View
    {
        $announcement = null;

        foreach ($this->activeAnnouncements() as $item) {
            if ($item['slug'] === $slug) {
                $announcement = $item;
                break;
            }
        }

        abort_if($announcement === null, 404);

        return view('announcements.show', [
            'announcement' => $announcement,
        ]);
    }

    /**
     * Daftar Program Studi (/program-studi).
     */
    public function programsIndex(Request $request): View
    {
        return view('programs.index', [
            'programs' => $this->paginate($request, $this->orderedPrograms(), 6),
        ]);
    }

    /**
     * Detail Program Studi berdasarkan slug (/program-studi/{slug}).
     */
    public function programsShow(string $slug): View
    {
        $program = null;

        foreach ($this->orderedPrograms() as $item) {
            if ($item['slug'] === $slug) {
                $program = $item;
                break;
            }
        }

        abort_if($program === null, 404);

        return view('programs.show', [
            'program' => $program,
        ]);
    }

    /**
     * Daftar Fasilitas Kampus (/fasilitas).
     */
    public function facilitiesIndex(Request $request): View
    {
        return view('facilities.index', [
            'facilities' => $this->paginate($request, $this->orderedFacilities(), 6),
        ]);
    }

    /**
     * Detail Fasilitas Kampus berdasarkan slug (/fasilitas/{slug}).
     */
    public function facilitiesShow(string $slug): View
    {
        $facility = null;

        foreach ($this->orderedFacilities() as $item) {
            if ($item['slug'] === $slug) {
                $facility = $item;
                break;
            }
        }

        abort_if($facility === null, 404);

        return view('facilities.show', [
            'facility' => $facility,
        ]);
    }

    /**
     * Urutkan agenda: terjadwal terdekat paling atas, lalu selesai & dibatalkan
     * berdasarkan tanggal terbaru. Setiap item dilengkapi label tampilan.
     *
     * @param  array<int, array<string, mixed>>  $events
     * @return array<int, array<string, mixed>>
     */
    private function orderedEvents(array $events): array
    {
        $rank = ['terjadwal' => 0, 'selesai' => 1, 'dibatalkan' => 2];

        usort($events, function (array $a, array $b) use ($rank): int {
            $rankA = $rank[$a['status']] ?? 3;
            $rankB = $rank[$b['status']] ?? 3;

            if ($rankA !== $rankB) {
                return $rankA <=> $rankB;
            }

            $dateA = $a['event_date']->timestamp;
            $dateB = $b['event_date']->timestamp;

            return $a['status'] === 'terjadwal' ? $dateA <=> $dateB : $dateB <=> $dateA;
        });

        return array_map(fn (array $event) => $this->decorateEvent($event), $events);
    }

    /**
     * Tambahkan label tanggal, waktu, excerpt, dan URL poster untuk tampilan.
     *
     * @param  array<string, mixed>  $event
     * @return array<string, mixed>
     */
    private function decorateEvent(array $event): array
    {
        $event['poster_url'] = $event['poster_path'] ? asset($event['poster_path']) : null;
        $event['category_label'] = self::CATEGORIES[$event['category']] ?? ucfirst($event['category']);
        $event['date_label'] = $this->formatTanggal($event['event_date']);
        $event['date_day_label'] = $this->formatTanggal($event['event_date'], true);
        $event['time_label'] = $this->labelWaktu($event['start_time'], $event['end_time']);
        $event['excerpt'] = $this->excerptFrom($event['description'], 150);

        return $event;
    }

    /**
     * Berita terbaru diurutkan berdasarkan tanggal terbit menurun.
     *
     * @return array<int, array<string, mixed>>
     */
    private function orderedNews(): array
    {
        $news = $this->content->news();

        usort($news, fn (array $a, array $b) => $b['published_at']->timestamp <=> $a['published_at']->timestamp);

        return array_map(fn (array $item) => $this->decorateNews($item), $news);
    }

    /**
     * @param  array<string, mixed>  $item
     * @return array<string, mixed>
     */
    private function decorateNews(array $item): array
    {
        $item['thumbnail_url'] = $item['thumbnail_path'] ? asset($item['thumbnail_path']) : null;
        $item['category_label'] = self::NEWS_CATEGORIES[$item['category']]
            ?? Str::title(str_replace('-', ' ', $item['category']));
        $item['date_label'] = $this->formatTanggal($item['published_at']);
        $item['published_label'] = $this->formatTanggal($item['published_at'], true);
        $item['excerpt'] = $item['excerpt'] ?: $this->excerptFrom($item['content'], 180);

        return $item;
    }

    /**
     * Pengumuman yang aktif dan berada dalam rentang tanggal tampil.
     *
     * @return array<int, array<string, mixed>>
     */
    private function activeAnnouncements(): array
    {
        $today = CarbonImmutable::today();

        $items = array_values(array_filter(
            $this->content->announcements(),
            function (array $item) use ($today): bool {
                $isActive = (bool) ($item['is_active'] ?? true);
                $hasStarted = $item['start_date'] === null || $item['start_date']->lte($today);
                $notEnded = $item['end_date'] === null || $item['end_date']->gte($today);

                return $isActive && $hasStarted && $notEnded;
            }
        ));

        usort($items, fn (array $a, array $b) => ($b['start_date']?->timestamp ?? 0) <=> ($a['start_date']?->timestamp ?? 0));

        return array_map(fn (array $item) => $this->decorateAnnouncement($item), $items);
    }

    /**
     * @param  array<string, mixed>  $item
     * @return array<string, mixed>
     */
    private function decorateAnnouncement(array $item): array
    {
        $excerpt = $this->excerptFrom($item['content'], 170);

        $item['excerpt'] = $excerpt;
        $item['summary'] = $excerpt;
        $item['start_date_label'] = $item['start_date']
            ? $this->formatTanggal($item['start_date'], true)
            : 'Segera diumumkan';
        $item['end_date_label'] = $item['end_date']
            ? $this->formatTanggal($item['end_date'], true)
            : 'Tanpa batas waktu';
        $item['valid_until_label'] = $item['end_date']
            ? 'Berlaku s.d. '.$this->formatTanggal($item['end_date'])
            : 'Tanpa batas waktu';

        if ($item['start_date'] && $item['end_date']) {
            $item['date_range_label'] = $this->formatTanggal($item['start_date']).' – '.$this->formatTanggal($item['end_date']);
        } elseif ($item['end_date']) {
            $item['date_range_label'] = 'Berlaku hingga '.$this->formatTanggal($item['end_date']);
        } elseif ($item['start_date']) {
            $item['date_range_label'] = 'Berlaku mulai '.$this->formatTanggal($item['start_date']);
        } else {
            $item['date_range_label'] = 'Tanpa batas waktu';
        }

        return $item;
    }

    /**
     * Program Studi beserta label tampilan.
     *
     * @return array<int, array<string, mixed>>
     */
    private function orderedPrograms(): array
    {
        return array_map(function (array $item): array {
            $item['image_url'] = $item['image_path'] ? asset($item['image_path']) : null;
            $item['excerpt'] = $this->excerptFrom($item['description'], 165);

            return $item;
        }, $this->content->studyPrograms());
    }

    /**
     * Fasilitas Kampus beserta label tampilan.
     *
     * @return array<int, array<string, mixed>>
     */
    private function orderedFacilities(): array
    {
        return array_map(function (array $item): array {
            $item['image_url'] = $item['image_path'] ? asset($item['image_path']) : null;
            $item['excerpt'] = $this->excerptFrom($item['description'], 150);

            return $item;
        }, $this->content->facilities());
    }

    /**
     * Buat paginasi sederhana dari array data (siap diganti ->paginate() saat memakai Eloquent).
     *
     * @param  array<int, array<string, mixed>>  $items
     */
    private function paginate(Request $request, array $items, int $perPage): LengthAwarePaginator
    {
        $total = count($items);
        $lastPage = max(1, (int) ceil($total / $perPage));
        $pageInput = $request->query('page');
        $page = min(max(1, is_numeric($pageInput) ? (int) $pageInput : 1), $lastPage);

        $paginator = new LengthAwarePaginator(
            array_slice($items, ($page - 1) * $perPage, $perPage),
            $total,
            $perPage,
            $page,
            [
                'path' => $request->url(),
                'pageName' => 'page',
            ]
        );
        $paginator->withQueryString();

        return $paginator;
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
