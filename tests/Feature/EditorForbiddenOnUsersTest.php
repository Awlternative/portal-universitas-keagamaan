<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EditorForbiddenOnUsersTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_receives_403_on_admin_only_modules(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->get('/admin/users')->assertForbidden();
        $this->actingAs($editor)->get('/admin/program-studi')->assertForbidden();
        $this->actingAs($editor)->get('/admin/fasilitas')->assertForbidden();
    }

    public function test_editor_can_access_allowed_modules(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->get('/admin')->assertOk()->assertSee('Editor');
        $this->actingAs($editor)->get('/admin/kajian')->assertOk();
        $this->actingAs($editor)->get('/admin/berita')->assertOk();
        $this->actingAs($editor)->get('/admin/pengumuman')->assertOk();
    }
}
