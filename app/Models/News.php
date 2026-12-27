<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use App\Support\MediaStorage;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'title',
    'slug',
    'excerpt',
    'content',
    'thumbnail_path',
    'published_at',
    'user_id',
])]
class News extends Model
{
    use HasFactory, HasUniqueSlug;

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function thumbnailUrl(): ?string
    {
        return MediaStorage::url($this->thumbnail_path);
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
