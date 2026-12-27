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
    'faculty',
    'degree',
    'accreditation',
    'description',
    'image_path',
])]
class StudyProgram extends Model
{
    use HasFactory, HasUniqueSlug;

    public const DEGREES = ['D3', 'D4', 'S1', 'S2', 'S3'];

    public const ACCREDITATIONS = ['Unggul', 'A', 'Baik Sekali', 'B', 'Baik', 'C'];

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
