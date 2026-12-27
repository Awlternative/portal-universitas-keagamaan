<?php

namespace App\Http\Requests;

use App\Models\ReligiousEvent;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReligiousEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $startTime = $this->input('start_time');
        $endTime = $this->input('end_time');

        $this->merge([
            'start_time' => is_string($startTime) && $startTime !== '' ? substr(trim($startTime), 0, 5) : $startTime,
            'end_time' => is_string($endTime) && trim($endTime) !== '' ? substr(trim($endTime), 0, 5) : null,
        ]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'speaker' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string', Rule::in(array_keys(ReligiousEvent::CATEGORIES))],
            'event_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['nullable', 'date_format:H:i', 'after:start_time'],
            'location' => ['required', 'string', 'max:150'],
            'status' => ['required', 'string', Rule::in(array_keys(ReligiousEvent::STATUSES))],
            'description' => ['required', 'string'],
            'poster' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul agenda kajian wajib diisi.',
            'title.max' => 'Judul agenda maksimal 150 karakter.',
            'speaker.required' => 'Nama penceramah/pemateri wajib diisi.',
            'category.required' => 'Kategori agenda wajib dipilih.',
            'category.in' => 'Kategori agenda tidak valid.',
            'event_date.required' => 'Tanggal pelaksanaan wajib diisi.',
            'event_date.date' => 'Format tanggal pelaksanaan tidak valid.',
            'start_time.required' => 'Waktu mulai wajib diisi.',
            'start_time.date_format' => 'Format waktu mulai harus JJ:MM.',
            'end_time.date_format' => 'Format waktu selesai harus JJ:MM.',
            'end_time.after' => 'Waktu selesai harus setelah waktu mulai.',
            'location.required' => 'Lokasi kegiatan wajib diisi.',
            'status.required' => 'Status agenda wajib dipilih.',
            'status.in' => 'Status agenda tidak valid.',
            'description.required' => 'Deskripsi lengkap kegiatan wajib diisi.',
            'poster.image' => 'File poster harus berupa gambar.',
            'poster.mimes' => 'Poster harus berformat jpg, jpeg, png, atau webp.',
            'poster.max' => 'Ukuran poster maksimal 2 MB.',
        ];
    }
}
