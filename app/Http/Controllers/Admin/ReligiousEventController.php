<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReligiousEventRequest;
use App\Models\ReligiousEvent;
use App\Support\MediaStorage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReligiousEventController extends Controller
{
    public function index(Request $request): View
    {
        $search = is_string($request->query('q')) ? trim((string) $request->query('q')) : '';
        $category = is_string($request->query('category')) && array_key_exists($request->query('category'), ReligiousEvent::CATEGORIES)
            ? (string) $request->query('category')
            : '';
        $status = is_string($request->query('status')) && array_key_exists($request->query('status'), ReligiousEvent::STATUSES)
            ? (string) $request->query('status')
            : '';

        $events = ReligiousEvent::query()
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->when($search !== '', function ($query) use ($search): void {
                $needle = '%'.mb_strtolower($search).'%';
                $query->where(function ($sub) use ($needle): void {
                    $sub->whereRaw('LOWER(title) LIKE ?', [$needle])
                        ->orWhereRaw('LOWER(speaker) LIKE ?', [$needle]);
                });
            })
            ->orderedUpcomingFirst()
            ->paginate(10)
            ->withQueryString();

        return view('admin.events.index', [
            'events' => $events,
            'search' => $search,
            'category' => $category,
            'status' => $status,
            'categories' => ReligiousEvent::CATEGORIES,
            'statuses' => ReligiousEvent::STATUSES,
        ]);
    }

    public function create(): View
    {
        return view('admin.events.create', [
            'event' => new ReligiousEvent(['status' => 'terjadwal', 'category' => 'kajian']),
            'categories' => ReligiousEvent::CATEGORIES,
            'statuses' => ReligiousEvent::STATUSES,
        ]);
    }

    public function store(ReligiousEventRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['poster']);
        $data['user_id'] = $request->user()?->id;

        if ($request->hasFile('poster')) {
            $data['poster_path'] = MediaStorage::store($request->file('poster'), 'events');
        }

        ReligiousEvent::query()->create($data);

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Agenda kajian berhasil ditambahkan.');
    }

    public function edit(ReligiousEvent $event): View
    {
        return view('admin.events.edit', [
            'event' => $event,
            'categories' => ReligiousEvent::CATEGORIES,
            'statuses' => ReligiousEvent::STATUSES,
        ]);
    }

    public function update(ReligiousEventRequest $request, ReligiousEvent $event): RedirectResponse
    {
        $data = $request->safe()->except(['poster']);

        if ($request->hasFile('poster')) {
            $data['poster_path'] = MediaStorage::replace($request->file('poster'), 'events', $event->poster_path);
        }

        $event->update($data);

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Agenda kajian berhasil diperbarui.');
    }

    public function destroy(ReligiousEvent $event): RedirectResponse
    {
        MediaStorage::delete($event->poster_path);
        $event->delete();

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Agenda kajian berhasil dihapus.');
    }
}
