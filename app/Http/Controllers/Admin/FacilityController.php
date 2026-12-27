<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\FacilityRequest;
use App\Models\Facility;
use App\Support\MediaStorage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FacilityController extends Controller
{
    public function index(Request $request): View
    {
        $search = is_string($request->query('q')) ? trim((string) $request->query('q')) : '';

        $facilities = Facility::query()
            ->when($search !== '', function ($query) use ($search): void {
                $needle = '%'.mb_strtolower($search).'%';
                $query->whereRaw('LOWER(name) LIKE ?', [$needle]);
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.facilities.index', [
            'facilities' => $facilities,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.facilities.create', [
            'facility' => new Facility,
        ]);
    }

    public function store(FacilityRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['image']);

        if ($request->hasFile('image')) {
            $data['image_path'] = MediaStorage::store($request->file('image'), 'facilities');
        }

        Facility::query()->create($data);

        return redirect()
            ->route('admin.facilities.index')
            ->with('success', 'Fasilitas kampus berhasil ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        return view('admin.facilities.edit', [
            'facility' => $facility,
        ]);
    }

    public function update(FacilityRequest $request, Facility $facility): RedirectResponse
    {
        $data = $request->safe()->except(['image']);

        if ($request->hasFile('image')) {
            $data['image_path'] = MediaStorage::replace($request->file('image'), 'facilities', $facility->image_path);
        }

        $facility->update($data);

        return redirect()
            ->route('admin.facilities.index')
            ->with('success', 'Fasilitas kampus berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        MediaStorage::delete($facility->image_path);
        $facility->delete();

        return redirect()
            ->route('admin.facilities.index')
            ->with('success', 'Fasilitas kampus berhasil dihapus.');
    }
}
