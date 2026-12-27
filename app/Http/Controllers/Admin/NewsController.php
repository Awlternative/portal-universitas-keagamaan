<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\NewsRequest;
use App\Models\News;
use App\Support\MediaStorage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $search = is_string($request->query('q')) ? trim((string) $request->query('q')) : '';

        $articles = News::query()
            ->when($search !== '', function ($query) use ($search): void {
                $needle = '%'.mb_strtolower($search).'%';
                $query->whereRaw('LOWER(title) LIKE ?', [$needle]);
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.news.index', [
            'articles' => $articles,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.news.create', [
            'article' => new News(['published_at' => now()]),
        ]);
    }

    public function store(NewsRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['thumbnail']);
        $data['user_id'] = $request->user()?->id;

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail_path'] = MediaStorage::store($request->file('thumbnail'), 'news');
        }

        News::query()->create($data);

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(News $news): View
    {
        return view('admin.news.edit', [
            'article' => $news,
        ]);
    }

    public function update(NewsRequest $request, News $news): RedirectResponse
    {
        $data = $request->safe()->except(['thumbnail']);

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail_path'] = MediaStorage::replace($request->file('thumbnail'), 'news', $news->thumbnail_path);
        }

        $news->update($data);

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news): RedirectResponse
    {
        MediaStorage::delete($news->thumbnail_path);
        $news->delete();

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita berhasil dihapus.');
    }
}
