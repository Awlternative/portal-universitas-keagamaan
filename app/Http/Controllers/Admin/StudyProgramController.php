<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StudyProgramRequest;
use App\Models\StudyProgram;
use App\Support\MediaStorage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StudyProgramController extends Controller
{
    public function index(Request $request): View
    {
        $search = is_string($request->query('q')) ? trim((string) $request->query('q')) : '';

        $programs = StudyProgram::query()
            ->when($search !== '', function ($query) use ($search): void {
                $needle = '%'.mb_strtolower($search).'%';
                $query->where(function ($sub) use ($needle): void {
                    $sub->whereRaw('LOWER(name) LIKE ?', [$needle])
                        ->orWhereRaw('LOWER(faculty) LIKE ?', [$needle]);
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.programs.index', [
            'programs' => $programs,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.programs.create', [
            'program' => new StudyProgram(['degree' => 'S1']),
            'degrees' => StudyProgram::DEGREES,
            'accreditations' => StudyProgram::ACCREDITATIONS,
        ]);
    }

    public function store(StudyProgramRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['image']);

        if ($request->hasFile('image')) {
            $data['image_path'] = MediaStorage::store($request->file('image'), 'programs');
        }

        StudyProgram::query()->create($data);

        return redirect()
            ->route('admin.programs.index')
            ->with('success', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $program): View
    {
        return view('admin.programs.edit', [
            'program' => $program,
            'degrees' => StudyProgram::DEGREES,
            'accreditations' => StudyProgram::ACCREDITATIONS,
        ]);
    }

    public function update(StudyProgramRequest $request, StudyProgram $program): RedirectResponse
    {
        $data = $request->safe()->except(['image']);

        if ($request->hasFile('image')) {
            $data['image_path'] = MediaStorage::replace($request->file('image'), 'programs', $program->image_path);
        }

        $program->update($data);

        return redirect()
            ->route('admin.programs.index')
            ->with('success', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $program): RedirectResponse
    {
        MediaStorage::delete($program->image_path);
        $program->delete();

        return redirect()
            ->route('admin.programs.index')
            ->with('success', 'Program studi berhasil dihapus.');
    }
}
