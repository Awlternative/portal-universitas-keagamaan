@if ($errors->any())
    <div role="alert" class="mb-5 rounded-md border border-status-cancelled-text/25 bg-status-cancelled-bg px-4 py-3 text-status-cancelled-text">
        <p class="font-label text-label-md">Periksa kembali isian berikut:</p>
        <ul class="mt-1 list-disc space-y-0.5 pl-5 font-body text-body-md">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="space-y-5" x-data="{ previewUrl: @js($article->thumbnailUrl()) }">
    <div>
        <label for="title" class="mb-1.5 block font-label text-label-md text-on-surface">
            Judul Berita <span class="text-error">*</span>
        </label>
        <input id="title" name="title" type="text" maxlength="180" value="{{ old('title', $article->title) }}" required class="w-full rounded border bg-surface px-3 py-2.5 font-body text-body-md focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30 {{ $errors->has('title') ? 'border-error' : 'border-outline-variant' }}">
        @error('title') <p class="mt-1 text-body-md text-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="excerpt" class="mb-1.5 block font-label text-label-md text-on-surface">
            Ringkasan Singkat <span class="text-error">*</span>
        </label>
        <textarea id="excerpt" name="excerpt" rows="2" maxlength="300" required class="w-full rounded border bg-surface px-3 py-2.5 font-body text-body-md focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30 {{ $errors->has('excerpt') ? 'border-error' : 'border-outline-variant' }}">{{ old('excerpt', $article->excerpt) }}</textarea>
        @error('excerpt') <p class="mt-1 text-body-md text-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="content" class="mb-1.5 block font-label text-label-md text-on-surface">
            Isi Lengkap Berita <span class="text-error">*</span>
        </label>
        <textarea id="content" name="content" rows="8" required class="w-full rounded border bg-surface px-3 py-2.5 font-body text-body-md focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30 {{ $errors->has('content') ? 'border-error' : 'border-outline-variant' }}">{{ old('content', $article->content) }}</textarea>
        @error('content') <p class="mt-1 text-body-md text-error">{{ $message }}</p> @enderror
    </div>

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
        <div>
            <label for="published_at" class="mb-1.5 block font-label text-label-md text-on-surface">
                Tanggal Terbit <span class="text-on-surface-variant">(opsional)</span>
            </label>
            <input id="published_at" name="published_at" type="datetime-local" value="{{ old('published_at', $article->published_at?->format('Y-m-d\TH:i')) }}" class="w-full rounded border bg-surface px-3 py-2.5 font-body text-body-md focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30 {{ $errors->has('published_at') ? 'border-error' : 'border-outline-variant' }}">
            @error('published_at') <p class="mt-1 text-body-md text-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="thumbnail" class="mb-1.5 block font-label text-label-md text-on-surface">
                Thumbnail <span class="text-on-surface-variant">(jpg/png/webp · maks. 2 MB)</span>
            </label>
            <input id="thumbnail" name="thumbnail" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" @change="const file = $event.target.files[0]; if (file) previewUrl = URL.createObjectURL(file);" class="block w-full rounded border border-outline-variant bg-surface px-3 py-2 font-body text-body-md file:mr-3 file:rounded file:border-0 file:bg-primary file:px-3 file:py-1.5 file:font-label file:text-label-md file:text-on-primary">
            @error('thumbnail') <p class="mt-1 text-body-md text-error">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="aspect-[16/10] w-full max-w-[240px] overflow-hidden rounded-md border border-outline-variant bg-surface-container-low">
        <template x-if="previewUrl">
            <img :src="previewUrl" alt="Pratinjau thumbnail berita" class="h-full w-full object-cover">
        </template>
        <template x-if="!previewUrl">
            <div class="flex h-full w-full flex-col items-center justify-center gap-1 text-on-surface-variant">
                <x-icon name="photo" class="h-8 w-8" />
                <span class="font-body text-body-md">Belum ada thumbnail</span>
            </div>
        </template>
    </div>
</div>

<div class="mt-6 flex flex-col-reverse gap-3 border-t border-outline-variant pt-5 sm:flex-row sm:justify-end">
    <a href="{{ route('admin.news.index') }}" class="inline-flex items-center justify-center rounded border border-outline-variant bg-surface-container-lowest px-5 py-2.5 font-label text-label-lg text-on-surface hover:bg-surface-container-low">Batal</a>
    <button type="submit" class="inline-flex items-center justify-center gap-2 rounded bg-primary px-5 py-2.5 font-label text-label-lg text-on-primary hover:bg-primary/90">
        <x-icon name="check" class="h-4 w-4" />
        <span>{{ $submitLabel }}</span>
    </button>
</div>
