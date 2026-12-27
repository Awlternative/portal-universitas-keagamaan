<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\News;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\CreatesFakeImages;
use Tests\TestCase;

class MediaUploadTest extends TestCase
{
    use CreatesFakeImages, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        config(['filesystems.uploads_disk' => 'public']);
    }

    public function test_admin_can_upload_replace_and_delete_news_thumbnail(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin/berita/create')
            ->assertOk()
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertSee('name="thumbnail"', false);

        $this->actingAs($admin)
            ->post('/admin/berita', [
                'title' => 'Berita Dengan Thumbnail Unggahan',
                'excerpt' => 'Ringkasan berita thumbnail.',
                'content' => 'Isi lengkap berita thumbnail.',
                'published_at' => now()->toDateTimeString(),
                'thumbnail' => $this->fakePngUpload('berita.png'),
            ])
            ->assertRedirect('/admin/berita');

        $article = News::query()->where('title', 'Berita Dengan Thumbnail Unggahan')->firstOrFail();
        $oldPath = $article->thumbnail_path;

        $this->assertStringStartsWith('news/', $oldPath);
        Storage::disk('public')->assertExists($oldPath);

        $this->actingAs($admin)
            ->get('/admin/berita')
            ->assertOk()
            ->assertSee('storage/'.$oldPath);

        $this->get('/berita/'.$article->slug)
            ->assertOk()
            ->assertSee('storage/'.$oldPath);

        $this->actingAs($admin)
            ->put('/admin/berita/'.$article->id, [
                'title' => 'Berita Dengan Thumbnail Unggahan',
                'excerpt' => 'Ringkasan berita thumbnail.',
                'content' => 'Isi lengkap berita thumbnail.',
                'published_at' => now()->toDateTimeString(),
                'thumbnail' => $this->fakePngUpload('berita-baru.png'),
            ])
            ->assertRedirect('/admin/berita');

        $article->refresh();
        $newPath = $article->thumbnail_path;

        $this->assertNotSame($oldPath, $newPath);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($newPath);

        $this->actingAs($admin)
            ->delete('/admin/berita/'.$article->id)
            ->assertRedirect('/admin/berita');

        $this->assertDatabaseMissing('news', ['id' => $article->id]);
        Storage::disk('public')->assertMissing($newPath);
    }

    public function test_admin_can_upload_replace_and_delete_study_program_image(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin/program-studi/create')
            ->assertOk()
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertSee('name="image"', false);

        $this->actingAs($admin)
            ->post('/admin/program-studi', [
                'name' => 'Informatika Keagamaan',
                'faculty' => 'Fakultas Sains dan Teknologi',
                'degree' => 'S1',
                'accreditation' => 'Unggul',
                'description' => 'Program studi dengan citra unggahan.',
                'image' => $this->fakePngUpload('prodi.png'),
            ])
            ->assertRedirect('/admin/program-studi');

        $program = StudyProgram::query()->where('name', 'Informatika Keagamaan')->firstOrFail();
        $oldPath = $program->image_path;

        $this->assertStringStartsWith('programs/', $oldPath);
        Storage::disk('public')->assertExists($oldPath);

        $this->actingAs($admin)
            ->get('/admin/program-studi')
            ->assertOk()
            ->assertSee('storage/'.$oldPath);

        $this->get('/program-studi/'.$program->slug)
            ->assertOk()
            ->assertSee('storage/'.$oldPath);

        $this->actingAs($admin)
            ->put('/admin/program-studi/'.$program->id, [
                'name' => 'Informatika Keagamaan',
                'faculty' => 'Fakultas Sains dan Teknologi',
                'degree' => 'S1',
                'accreditation' => 'Unggul',
                'description' => 'Program studi dengan citra unggahan.',
                'image' => $this->fakePngUpload('prodi-baru.png'),
            ])
            ->assertRedirect('/admin/program-studi');

        $program->refresh();
        $newPath = $program->image_path;

        $this->assertNotSame($oldPath, $newPath);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($newPath);

        $this->actingAs($admin)
            ->delete('/admin/program-studi/'.$program->id)
            ->assertRedirect('/admin/program-studi');

        $this->assertDatabaseMissing('study_programs', ['id' => $program->id]);
        Storage::disk('public')->assertMissing($newPath);
    }

    public function test_admin_can_upload_replace_and_delete_facility_image(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin/fasilitas/create')
            ->assertOk()
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertSee('name="image"', false);

        $this->actingAs($admin)
            ->post('/admin/fasilitas', [
                'name' => 'Masjid Kampus Uji',
                'description' => 'Fasilitas dengan foto unggahan.',
                'image' => $this->fakePngUpload('fasilitas.png'),
            ])
            ->assertRedirect('/admin/fasilitas');

        $facility = Facility::query()->where('name', 'Masjid Kampus Uji')->firstOrFail();
        $oldPath = $facility->image_path;

        $this->assertStringStartsWith('facilities/', $oldPath);
        Storage::disk('public')->assertExists($oldPath);

        $this->actingAs($admin)
            ->get('/admin/fasilitas')
            ->assertOk()
            ->assertSee('storage/'.$oldPath);

        $this->get('/fasilitas/'.$facility->slug)
            ->assertOk()
            ->assertSee('storage/'.$oldPath);

        $this->actingAs($admin)
            ->put('/admin/fasilitas/'.$facility->id, [
                'name' => 'Masjid Kampus Uji',
                'description' => 'Fasilitas dengan foto unggahan.',
                'image' => $this->fakePngUpload('fasilitas-baru.png'),
            ])
            ->assertRedirect('/admin/fasilitas');

        $facility->refresh();
        $newPath = $facility->image_path;

        $this->assertNotSame($oldPath, $newPath);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($newPath);

        $this->actingAs($admin)
            ->delete('/admin/fasilitas/'.$facility->id)
            ->assertRedirect('/admin/fasilitas');

        $this->assertDatabaseMissing('facilities', ['id' => $facility->id]);
        Storage::disk('public')->assertMissing($newPath);
    }
}
