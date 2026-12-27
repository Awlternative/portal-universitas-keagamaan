<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use App\Support\MediaStorage;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'title',
    'slug',
    'speaker',
    'category',
    'event_date',
    'start_time',
    'end_time',
    'location',
    'description',
    'poster_path',
    'status',
    'user_id',
])]
class ReligiousEvent extends Model
{
    use HasFactory, HasUniqueSlug;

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

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function posterUrl(): ?string
    {
        return MediaStorage::url($this->poster_path);
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? ucfirst((string) $this->category);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst((string) $this->status);
    }

    /**
     * Urutkan agenda terjadwal terdekat di posisi atas, lalu selesai & dibatalkan terbaru.
     * Kompatibel penuh dengan MySQL, PostgreSQL, dan SQLite.
     */
    public function scopeOrderedUpcomingFirst(Builder $query): Builder
    {
        return $query
            ->orderByRaw("CASE WHEN status = 'terjadwal' THEN 0 WHEN status = 'selesai' THEN 1 ELSE 2 END ASC")
            ->orderByRaw("CASE WHEN status = 'terjadwal' THEN event_date END ASC")
            ->orderBy('event_date', 'desc')
            ->orderBy('start_time', 'asc')
            ->orderBy('id', 'asc');
    }

    protected function slugSourceColumn(): string
    {
        return 'title';
    }

    protected function slugMaxLength(): int
    {
        return 180;
    }
}
