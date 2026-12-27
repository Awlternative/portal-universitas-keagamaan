<?php

namespace Tests\Feature;

use App\Models\ReligiousEvent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\CreatesFakeImages;
use Tests\TestCase;

class AdminCrudReligiousEventTest extends TestCase
{
    use CreatesFakeImages, RefreshDatabase;

    public function test_admin_can_create_update_and_delete_religious_event_with_poster(): void
    {
        Storage::fake('public');
        config(['filesystems.uploads_disk' => 'public']);

        $admin = User::factory()->admin()->create();
        $poster1 = $this->fakePngUpload('poster-awal.png');

        $createResponse = $this->actingAs($admin)->post('/admin/kajian', [
            'title' => 'Kajian Akhlak Mahasiswa Baru',
            'speaker' => 'Ustaz Ahmad Fauzi',
            'category' => 'kajian',
            'event_date' => now()->addDays(5)->toDateString(),
            'start_time' => '09:00',
            'end_time' => '11:00',
            'location' => 'Masjid Kampus UMN',
            'status' => 'terjadwal',
            'description' => 'Pembahasan akhlak dalam menuntut ilmu.',
            'poster' => $poster1,
        ]);

        $createResponse->assertRedirect('/admin/kajian');

        $event = ReligiousEvent::query()->where('title', 'Kajian Akhlak Mahasiswa Baru')->firstOrFail();
        $oldPosterPath = $event->poster_path;

        $this->assertNotNull($oldPosterPath);
        $this->assertStringStartsWith('events/', $oldPosterPath);
        Storage::disk('public')->assertExists($oldPosterPath);

        $this->get('/kajian/'.$event->slug)
            ->assertOk()
            ->assertSee('storage/'.$oldPosterPath)
            ->assertDontSee('images/poster-kajian.svg');

        $poster2 = $this->fakePngUpload('poster-baru.png');

        $this->actingAs($admin)->put('/admin/kajian/'.$event->id, [
            'title' => 'Kajian Akhlak Mahasiswa Revisi',
            'speaker' => 'Dr. Ahmad Fauzi',
            'category' => 'seminar',
            'event_date' => now()->addDays(7)->toDateString(),
            'start_time' => '10:00',
            'end_time' => '12:00',
            'location' => 'Aula Utama UMN',
            'status' => 'selesai',
            'description' => 'Deskripsi agenda diperbarui.',
            'poster' => $poster2,
        ])->assertRedirect('/admin/kajian');

        $event->refresh();

        $this->assertSame('Kajian Akhlak Mahasiswa Revisi', $event->title);
        $this->assertSame('selesai', $event->status);
        $this->assertNotSame($oldPosterPath, $event->poster_path);
        Storage::disk('public')->assertMissing($oldPosterPath);
        Storage::disk('public')->assertExists($event->poster_path);

        $newPosterPath = $event->poster_path;

        $this->actingAs($admin)
            ->delete('/admin/kajian/'.$event->id)
            ->assertRedirect('/admin/kajian');

        $this->assertDatabaseMissing('religious_events', ['id' => $event->id]);
        Storage::disk('public')->assertMissing($newPosterPath);
    }

    public function test_server_validation_rejects_empty_and_invalid_religious_event_input(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from('/admin/kajian/create')
            ->post('/admin/kajian', [])
            ->assertRedirect('/admin/kajian/create')
            ->assertSessionHasErrors([
                'title',
                'speaker',
                'category',
                'event_date',
                'start_time',
                'location',
                'status',
                'description',
            ]);

        $this->actingAs($admin)
            ->post('/admin/kajian', [
                'title' => 'Invalid Enum Test',
                'speaker' => 'Pemateri',
                'category' => 'tidak-valid',
                'event_date' => now()->toDateString(),
                'start_time' => '09:00',
                'end_time' => '08:00',
                'location' => 'Aula',
                'status' => 'status-palsu',
                'description' => 'Uji validasi.',
            ])
            ->assertSessionHasErrors(['category', 'status', 'end_time']);
    }

    public function test_admin_cannot_delete_own_account(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->delete('/admin/users/'.$admin->id)
            ->assertRedirect('/admin/users')
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }
}
