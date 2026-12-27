<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use App\Support\MediaStorage;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name',
    'slug',
    'description',
    'image_path',
])]
class Facility extends Model
{
    use HasFactory, HasUniqueSlug;

    public function imageUrl(): ?string
    {
        return MediaStorage::url($this->image_path);
    }

    protected function slugSourceColumn(): string
    {
        return 'name';
    }

    protected function slugMaxLength(): int
    {
        return 180;
    }
}
