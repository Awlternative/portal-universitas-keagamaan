<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\ReligiousEvent;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $stats = [
            'events' => ReligiousEvent::query()->count(),
            'news' => News::query()->count(),
            'announcements' => Announcement::query()->count(),
            'programs' => StudyProgram::query()->count(),
            'facilities' => Facility::query()->count(),
            'users' => $request->user()?->isAdmin() ? User::query()->count() : null,
        ];

        $upcomingEvents = ReligiousEvent::query()
            ->where('status', 'terjadwal')
            ->orderBy('event_date')
            ->orderBy('start_time')
            ->limit(5)
            ->get();

        return view('admin.dashboard', [
            'stats' => $stats,
            'upcomingEvents' => $upcomingEvents,
        ]);
    }
}
