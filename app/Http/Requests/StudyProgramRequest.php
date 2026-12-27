<?php

namespace App\Http\Requests;

use App\Models\StudyProgram;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StudyProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'faculty' => ['required', 'string', 'max:150'],
            'degree' => ['required', 'string', 'max:20', Rule::in(StudyProgram::DEGREES)],
            'accreditation' => ['nullable', 'string', 'max:30'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama program studi wajib diisi.',
            'faculty.required' => 'Nama fakultas wajib diisi.',
            'degree.required' => 'Jenjang pendidikan wajib dipilih.',
            'degree.in' => 'Jenjang pendidikan tidak valid.',
            'description.required' => 'Deskripsi program studi wajib diisi.',
            'image.image' => 'File gambar harus berupa gambar.',
            'image.mimes' => 'Gambar harus berformat jpg, jpeg, png, atau webp.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }
}
