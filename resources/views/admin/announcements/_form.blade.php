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

<div class="space-y-5">
    <div>
        <label for="title" class="mb-1.5 block font-label text-label-md text-on-surface">
            Judul Pengumuman <span class="text-error">*</span>
        </label>
        <input id="title" name="title" type="text" maxlength="180" value="{{ old('title', $announcement->title) }}" required class="w-full rounded border bg-surface px-3 py-2.5 font-body text-body-md focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30 {{ $errors->has('title') ? 'border-error' : 'border-outline-variant' }}">
        @error('title') <p class="mt-1 text-body-md text-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="content" class="mb-1.5 block font-label text-label-md text-on-surface">
            Isi Pengumuman <span class="text-error">*</span>
        </label>
        <textarea id="content" name="content" rows="7" required class="w-full rounded border bg-surface px-3 py-2.5 font-body text-body-md focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30 {{ $errors->has('content') ? 'border-error' : 'border-outline-variant' }}">{{ old('content', $announcement->content) }}</textarea>
        @error('content') <p class="mt-1 text-body-md text-error">{{ $message }}</p> @enderror
    </div>

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
        <div>
            <label for="start_date" class="mb-1.5 block font-label text-label-md text-on-surface">Tanggal Mulai Tampil</label>
            <input id="start_date" name="start_date" type="date" value="{{ old('start_date', $announcement->start_date?->format('Y-m-d')) }}" class="w-full rounded border bg-surface px-3 py-2.5 font-body text-body-md focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30 {{ $errors->has('start_date') ? 'border-error' : 'border-outline-variant' }}">
            @error('start_date') <p class="mt-1 text-body-md text-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="end_date" class="mb-1.5 block font-label text-label-md text-on-surface">Tanggal Berakhir</label>
            <input id="end_date" name="end_date" type="date" value="{{ old('end_date', $announcement->end_date?->format('Y-m-d')) }}" class="w-full rounded border bg-surface px-3 py-2.5 font-body text-body-md focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30 {{ $errors->has('end_date') ? 'border-error' : 'border-outline-variant' }}">
            @error('end_date') <p class="mt-1 text-body-md text-error">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="flex items-center gap-3 rounded-md border border-outline-variant bg-surface-container-low p-4">
        <input id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $announcement->is_active)) class="h-4 w-4 rounded border-outline-variant text-primary focus:ring-primary">
        <label for="is_active" class="font-label text-label-md text-on-surface">
            Tampilkan pengumuman ini di halaman publik (Aktif)
        </label>
    </div>
</div>

<div class="mt-6 flex flex-col-reverse gap-3 border-t border-outline-variant pt-5 sm:flex-row sm:justify-end">
    <a href="{{ route('admin.announcements.index') }}" class="inline-flex items-center justify-center rounded border border-outline-variant bg-surface-container-lowest px-5 py-2.5 font-label text-label-lg text-on-surface hover:bg-surface-container-low">Batal</a>
    <button type="submit" class="inline-flex items-center justify-center gap-2 rounded bg-primary px-5 py-2.5 font-label text-label-lg text-on-primary hover:bg-primary/90">
        <x-icon name="check" class="h-4 w-4" />
        <span>{{ $submitLabel }}</span>
    </button>
</div>
