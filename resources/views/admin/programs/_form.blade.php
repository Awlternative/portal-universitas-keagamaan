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

<div class="grid grid-cols-1 gap-5 md:grid-cols-2" x-data="{ previewUrl: @js($program->imageUrl()) }">
    <div class="md:col-span-2">
        <label for="name" class="mb-1.5 block font-label text-label-md text-on-surface">
            Nama Program Studi <span class="text-error">*</span>
        </label>
        <input id="name" name="name" type="text" maxlength="150" value="{{ old('name', $program->name) }}" required class="w-full rounded border bg-surface px-3 py-2.5 font-body text-body-md focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30 {{ $errors->has('name') ? 'border-error' : 'border-outline-variant' }}">
        @error('name') <p class="mt-1 text-body-md text-error">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="faculty" class="mb-1.5 block font-label text-label-md text-on-surface">
            Fakultas <span class="text-error">*</span>
        </label>
        <input id="faculty" name="faculty" type="text" maxlength="150" value="{{ old('faculty', $program->faculty) }}" required class="w-full rounded border bg-surface px-3 py-2.5 font-body text-body-md focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30 {{ $errors->has('faculty') ? 'border-error' : 'border-outline-variant' }}">
        @error('faculty') <p class="mt-1 text-body-md text-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="degree" class="mb-1.5 block font-label text-label-md text-on-surface">
            Jenjang <span class="text-error">*</span>
        </label>
        <select id="degree" name="degree" required class="w-full rounded border bg-surface px-3 py-2.5 font-body text-body-md focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30 {{ $errors->has('degree') ? 'border-error' : 'border-outline-variant' }}">
            @foreach ($degrees as $degree)
                <option value="{{ $degree }}" @selected(old('degree', $program->degree) === $degree)>{{ $degree }}</option>
            @endforeach
        </select>
        @error('degree') <p class="mt-1 text-body-md text-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="accreditation" class="mb-1.5 block font-label text-label-md text-on-surface">Akreditasi</label>
        <input id="accreditation" name="accreditation" type="text" maxlength="30" list="accreditation-list" value="{{ old('accreditation', $program->accreditation) }}" placeholder="Mis. Unggul, A, Baik Sekali" class="w-full rounded border bg-surface px-3 py-2.5 font-body text-body-md focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30 {{ $errors->has('accreditation') ? 'border-error' : 'border-outline-variant' }}">
        <datalist id="accreditation-list">
            @foreach ($accreditations as $acc)
                <option value="{{ $acc }}"></option>
            @endforeach
        </datalist>
        @error('accreditation') <p class="mt-1 text-body-md text-error">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="description" class="mb-1.5 block font-label text-label-md text-on-surface">
            Deskripsi &amp; Prospek Lulusan <span class="text-error">*</span>
        </label>
        <textarea id="description" name="description" rows="6" required class="w-full rounded border bg-surface px-3 py-2.5 font-body text-body-md focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30 {{ $errors->has('description') ? 'border-error' : 'border-outline-variant' }}">{{ old('description', $program->description) }}</textarea>
        @error('description') <p class="mt-1 text-body-md text-error">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="image" class="mb-1.5 block font-label text-label-md text-on-surface">
            Gambar Program Studi <span class="text-on-surface-variant">(jpg/png/webp · maks. 2 MB)</span>
        </label>
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start">
            <div class="aspect-[16/10] w-full max-w-[240px] overflow-hidden rounded-md border border-outline-variant bg-surface-container-low">
                <template x-if="previewUrl">
                    <img :src="previewUrl" alt="Pratinjau gambar program studi" class="h-full w-full object-cover">
                </template>
                <template x-if="!previewUrl">
                    <div class="flex h-full w-full flex-col items-center justify-center gap-1 text-on-surface-variant">
                        <x-icon name="photo" class="h-8 w-8" />
                        <span class="font-body text-body-md">Belum ada gambar</span>
                    </div>
                </template>
            </div>
            <div class="flex-1">
                <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" @change="const file = $event.target.files[0]; if (file) previewUrl = URL.createObjectURL(file);" class="block w-full rounded border border-outline-variant bg-surface px-3 py-2 font-body text-body-md file:mr-3 file:rounded file:border-0 file:bg-primary file:px-3 file:py-1.5 file:font-label file:text-label-md file:text-on-primary">
                @error('image') <p class="mt-1 text-body-md text-error">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>
</div>

<div class="mt-6 flex flex-col-reverse gap-3 border-t border-outline-variant pt-5 sm:flex-row sm:justify-end">
    <a href="{{ route('admin.programs.index') }}" class="inline-flex items-center justify-center rounded border border-outline-variant bg-surface-container-lowest px-5 py-2.5 font-label text-label-lg text-on-surface hover:bg-surface-container-low">Batal</a>
    <button type="submit" class="inline-flex items-center justify-center gap-2 rounded bg-primary px-5 py-2.5 font-label text-label-lg text-on-primary hover:bg-primary/90">
        <x-icon name="check" class="h-4 w-4" />
        <span>{{ $submitLabel }}</span>
    </button>
</div>
