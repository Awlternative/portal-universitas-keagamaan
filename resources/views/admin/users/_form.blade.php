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

<div class="grid grid-cols-1 gap-5 md:grid-cols-2">
    <div class="md:col-span-2">
        <label for="name" class="mb-1.5 block font-label text-label-md text-on-surface">
            Nama Lengkap <span class="text-error">*</span>
        </label>
        <input id="name" name="name" type="text" maxlength="100" value="{{ old('name', $managedUser->name) }}" required class="w-full rounded border bg-surface px-3 py-2.5 font-body text-body-md focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30 {{ $errors->has('name') ? 'border-error' : 'border-outline-variant' }}">
        @error('name') <p class="mt-1 text-body-md text-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="email" class="mb-1.5 block font-label text-label-md text-on-surface">
            Email <span class="text-error">*</span>
        </label>
        <input id="email" name="email" type="email" maxlength="150" value="{{ old('email', $managedUser->email) }}" required class="w-full rounded border bg-surface px-3 py-2.5 font-body text-body-md focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30 {{ $errors->has('email') ? 'border-error' : 'border-outline-variant' }}">
        @error('email') <p class="mt-1 text-body-md text-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="role" class="mb-1.5 block font-label text-label-md text-on-surface">
            Role Pengguna <span class="text-error">*</span>
        </label>
        <select id="role" name="role" required class="w-full rounded border bg-surface px-3 py-2.5 font-body text-body-md focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30 {{ $errors->has('role') ? 'border-error' : 'border-outline-variant' }}">
            @foreach ($roles as $value => $label)
                <option value="{{ $value }}" @selected(old('role', $managedUser->role) === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('role') <p class="mt-1 text-body-md text-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="password" class="mb-1.5 block font-label text-label-md text-on-surface">
            Kata Sandi @if (! $isUpdate)<span class="text-error">*</span>@endif
        </label>
        <input id="password" name="password" type="password" autocomplete="new-password" {{ $isUpdate ? '' : 'required' }} placeholder="{{ $isUpdate ? 'Kosongkan jika tidak diubah' : 'Minimal 8 karakter' }}" class="w-full rounded border bg-surface px-3 py-2.5 font-body text-body-md focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30 {{ $errors->has('password') ? 'border-error' : 'border-outline-variant' }}">
        @error('password') <p class="mt-1 text-body-md text-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="password_confirmation" class="mb-1.5 block font-label text-label-md text-on-surface">
            Konfirmasi Kata Sandi @if (! $isUpdate)<span class="text-error">*</span>@endif
        </label>
        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" {{ $isUpdate ? '' : 'required' }} placeholder="Ulangi kata sandi" class="w-full rounded border border-outline-variant bg-surface px-3 py-2.5 font-body text-body-md focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/30">
    </div>
</div>

<div class="mt-6 flex flex-col-reverse gap-3 border-t border-outline-variant pt-5 sm:flex-row sm:justify-end">
    <a href="{{ route('admin.users.index') }}" class="inline-flex items-center justify-center rounded border border-outline-variant bg-surface-container-lowest px-5 py-2.5 font-label text-label-lg text-on-surface hover:bg-surface-container-low">Batal</a>
    <button type="submit" class="inline-flex items-center justify-center gap-2 rounded bg-primary px-5 py-2.5 font-label text-label-lg text-on-primary hover:bg-primary/90">
        <x-icon name="check" class="h-4 w-4" />
        <span>{{ $submitLabel }}</span>
    </button>
</div>
