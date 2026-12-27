<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

#[Fillable([
    'title',
    'slug',
    'content',
    'start_date',
    'end_date',
    'is_active',
])]
class Announcement extends Model
{
    use HasFactory, HasUniqueSlug;

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Filter pengumuman yang aktif dan berada dalam rentang tanggal tampil hari ini.
     */
    public function scopeActivePublic(Builder $query): Builder
    {
        $today = Carbon::today()->toDateString();

        return $query
            ->where('is_active', true)
            ->where(function (Builder $sub) use ($today): void {
                $sub->whereNull('start_date')->orWhereDate('start_date', '<=', $today);
            })
            ->where(function (Builder $sub) use ($today): void {
                $sub->whereNull('end_date')->orWhereDate('end_date', '>=', $today);
            });
    }

    protected function slugSourceColumn(): string
    {
        return 'title';
    }

    protected function slugMaxLength(): int
    {
        return 200;
    }
}
