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

<div
    class="grid grid-cols-1 gap-5 md:grid-cols-2"
    x-data="{ previewUrl: @js($event->posterUrl()) }"
>
    <div class="md:col-span-2">
        <label for="title" class="mb-1.5 block font-label text-label-md text-on-surface">
            Judul Agenda Kajian <span class="text-error">*</span>
        </label>
        <input
            id="title"
            name="title"
            type="text"
            maxlength="150"
            value="{{ old('title', $event->title) }}"
            required
            class="w-full rounded border bg-surface px-3 py-2.5 font-body text-body-md focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30 {{ $errors->has('title') ? 'border-error' : 'border-outline-variant' }}"
        >
        @error('title') <p class="mt-1 text-body-md text-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="speaker" class="mb-1.5 block font-label text-label-md text-on-surface">
            Penceramah / Narasumber <span class="text-error">*</span>
        </label>
        <input
            id="speaker"
            name="speaker"
            type="text"
            maxlength="120"
            value="{{ old('speaker', $event->speaker) }}"
            required
            class="w-full rounded border bg-surface px-3 py-2.5 font-body text-body-md focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30 {{ $errors->has('speaker') ? 'border-error' : 'border-outline-variant' }}"
        >
        @error('speaker') <p class="mt-1 text-body-md text-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="category" class="mb-1.5 block font-label text-label-md text-on-surface">
            Kategori <span class="text-error">*</span>
        </label>
        <select
            id="category"
            name="category"
            required
            class="w-full rounded border bg-surface px-3 py-2.5 font-body text-body-md focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30 {{ $errors->has('category') ? 'border-error' : 'border-outline-variant' }}"
        >
            @foreach ($categories as $value => $label)
                <option value="{{ $value }}" @selected(old('category', $event->category) === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('category') <p class="mt-1 text-body-md text-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="event_date" class="mb-1.5 block font-label text-label-md text-on-surface">
            Tanggal Pelaksanaan <span class="text-error">*</span>
        </label>
        <input
            id="event_date"
            name="event_date"
            type="date"
            value="{{ old('event_date', $event->event_date?->format('Y-m-d')) }}"
            required
            class="w-full rounded border bg-surface px-3 py-2.5 font-body text-body-md focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30 {{ $errors->has('event_date') ? 'border-error' : 'border-outline-variant' }}"
        >
        @error('event_date') <p class="mt-1 text-body-md text-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="status" class="mb-1.5 block font-label text-label-md text-on-surface">
            Status <span class="text-error">*</span>
        </label>
        <select
            id="status"
            name="status"
            required
            class="w-full rounded border bg-surface px-3 py-2.5 font-body text-body-md focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30 {{ $errors->has('status') ? 'border-error' : 'border-outline-variant' }}"
        >
            @foreach ($statuses as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $event->status) === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status') <p class="mt-1 text-body-md text-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="start_time" class="mb-1.5 block font-label text-label-md text-on-surface">
            Jam Mulai <span class="text-error">*</span>
        </label>
        <input
            id="start_time"
            name="start_time"
            type="time"
            value="{{ old('start_time', $event->start_time ? substr($event->start_time, 0, 5) : '') }}"
            required
            class="w-full rounded border bg-surface px-3 py-2.5 font-body text-body-md focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30 {{ $errors->has('start_time') ? 'border-error' : 'border-outline-variant' }}"
        >
        @error('start_time') <p class="mt-1 text-body-md text-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="end_time" class="mb-1.5 block font-label text-label-md text-on-surface">
            Jam Selesai <span class="text-on-surface-variant">(opsional)</span>
        </label>
        <input
            id="end_time"
            name="end_time"
            type="time"
            value="{{ old('end_time', $event->end_time ? substr($event->end_time, 0, 5) : '') }}"
            class="w-full rounded border bg-surface px-3 py-2.5 font-body text-body-md focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30 {{ $errors->has('end_time') ? 'border-error' : 'border-outline-variant' }}"
        >
        @error('end_time') <p class="mt-1 text-body-md text-error">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="location" class="mb-1.5 block font-label text-label-md text-on-surface">
            Lokasi <span class="text-error">*</span>
        </label>
        <input
            id="location"
            name="location"
            type="text"
            maxlength="150"
            value="{{ old('location', $event->location) }}"
            required
            class="w-full rounded border bg-surface px-3 py-2.5 font-body text-body-md focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30 {{ $errors->has('location') ? 'border-error' : 'border-outline-variant' }}"
        >
        @error('location') <p class="mt-1 text-body-md text-error">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="description" class="mb-1.5 block font-label text-label-md text-on-surface">
            Deskripsi Lengkap <span class="text-error">*</span>
        </label>
        <textarea
            id="description"
            name="description"
            rows="6"
            required
            class="w-full rounded border bg-surface px-3 py-2.5 font-body text-body-md focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30 {{ $errors->has('description') ? 'border-error' : 'border-outline-variant' }}"
        >{{ old('description', $event->description) }}</textarea>
        @error('description') <p class="mt-1 text-body-md text-error">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="poster" class="mb-1.5 block font-label text-label-md text-on-surface">
            Poster Agenda <span class="text-on-surface-variant">(jpg, jpeg, png, webp · maks. 2 MB)</span>
        </label>
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start">
            <div class="aspect-[16/10] w-full max-w-[240px] overflow-hidden rounded-md border border-outline-variant bg-surface-container-low">
                <template x-if="previewUrl">
                    <img :src="previewUrl" alt="Pratinjau poster agenda" class="h-full w-full object-cover">
                </template>
                <template x-if="!previewUrl">
                    <div class="flex h-full w-full flex-col items-center justify-center gap-1 text-on-surface-variant">
                        <x-icon name="photo" class="h-8 w-8" />
                        <span class="font-body text-body-md">Belum ada poster</span>
                    </div>
                </template>
            </div>
            <div class="flex-1">
                <input
                    id="poster"
                    name="poster"
                    type="file"
                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                    @change="const file = $event.target.files[0]; if (file) previewUrl = URL.createObjectURL(file);"
                    class="block w-full rounded border border-outline-variant bg-surface px-3 py-2 font-body text-body-md file:mr-3 file:rounded file:border-0 file:bg-primary file:px-3 file:py-1.5 file:font-label file:text-label-md file:text-on-primary"
                >
                <p class="mt-2 font-body text-body-md text-on-surface-variant">
                    Biarkan kosong bila tidak ingin mengganti poster yang ada.
                </p>
                @error('poster') <p class="mt-1 text-body-md text-error">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>
</div>

<div class="mt-6 flex flex-col-reverse gap-3 border-t border-outline-variant pt-5 sm:flex-row sm:justify-end">
    <a
        href="{{ route('admin.events.index') }}"
        class="inline-flex items-center justify-center rounded border border-outline-variant bg-surface-container-lowest px-5 py-2.5 font-label text-label-lg text-on-surface hover:bg-surface-container-low"
    >
        Batal
    </a>
    <button
        type="submit"
        class="inline-flex items-center justify-center gap-2 rounded bg-primary px-5 py-2.5 font-label text-label-lg text-on-primary hover:bg-primary/90"
    >
        <x-icon name="check" class="h-4 w-4" />
        <span>{{ $submitLabel }}</span>
    </button>
</div>
