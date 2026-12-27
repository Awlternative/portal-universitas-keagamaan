<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\ReligiousEvent;
use App\Models\StudyProgram;
use App\Models\User;
use App\Support\PortalContent;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with realistic Universitas Muslim Nusantara data.
     */
    public function run(): void
    {
        $content = new PortalContent;

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@umn-banjarmasin.example'],
            [
                'name' => 'Administrator UMN',
                'password' => Hash::make(env('SEED_ADMIN_PASSWORD', 'password')),
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
            ]
        );

        $editor = User::query()->updateOrCreate(
            ['email' => 'editor@umn-banjarmasin.example'],
            [
                'name' => 'Editor Humas UMN',
                'password' => Hash::make(env('SEED_EDITOR_PASSWORD', 'password')),
                'role' => User::ROLE_EDITOR,
                'email_verified_at' => now(),
            ]
        );

        foreach ($content->events() as $index => $event) {
            ReligiousEvent::query()->updateOrCreate(
                ['slug' => $event['slug']],
                [
                    'title' => $event['title'],
                    'speaker' => $event['speaker'],
                    'category' => $event['category'],
                    'event_date' => $event['event_date']->toDateString(),
                    'start_time' => $event['start_time'],
                    'end_time' => $event['end_time'],
                    'location' => $event['location'],
                    'description' => $event['description'],
                    'poster_path' => $event['poster_path'],
                    'status' => $event['status'],
                    'user_id' => $index % 2 === 0 ? $admin->id : $editor->id,
                ]
            );
        }

        foreach ($content->news() as $index => $article) {
            News::query()->updateOrCreate(
                ['slug' => $article['slug']],
                [
                    'title' => $article['title'],
                    'excerpt' => $article['excerpt'],
                    'content' => $article['content'],
                    'thumbnail_path' => $article['thumbnail_path'],
                    'published_at' => $article['published_at']->toDateTimeString(),
                    'user_id' => $index % 2 === 0 ? $editor->id : $admin->id,
                ]
            );
        }

        foreach ($content->announcements() as $announcement) {
            Announcement::query()->updateOrCreate(
                ['slug' => $announcement['slug']],
                [
                    'title' => $announcement['title'],
                    'content' => $announcement['content'],
                    'start_date' => $announcement['start_date']?->toDateString(),
                    'end_date' => $announcement['end_date']?->toDateString(),
                    'is_active' => (bool) $announcement['is_active'],
                ]
            );
        }

        foreach ($content->studyPrograms() as $program) {
            StudyProgram::query()->updateOrCreate(
                ['slug' => $program['slug']],
                [
                    'name' => $program['name'],
                    'faculty' => $program['faculty'],
                    'degree' => $program['degree'],
                    'accreditation' => $program['accreditation'],
                    'description' => $program['description'],
                    'image_path' => $program['image_path'],
                ]
            );
        }

        foreach ($content->facilities() as $facility) {
            Facility::query()->updateOrCreate(
                ['slug' => $facility['slug']],
                [
                    'name' => $facility['name'],
                    'description' => $facility['description'],
                    'image_path' => $facility['image_path'],
                ]
            );
        }
    }
}
