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

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'speaker' => ['required', 'string', 'max:255'],
            'event_date' => ['required', 'date'],
            'location' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'description' => ['required', 'string', 'min:10'],
            'category' => ['required', Rule::in(ReligiousEvent::CATEGORIES)],
            'status' => ['required', Rule::in(ReligiousEvent::STATUSES)],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul kajian wajib diisi.',
            'speaker.required' => 'Penceramah / narasumber wajib diisi.',
            'event_date.required' => 'Tanggal & waktu kajian wajib diisi.',
            'event_date.date' => 'Format tanggal & waktu tidak valid.',
            'location.required' => 'Lokasi kajian wajib diisi.',
            'image.image' => 'Berkas harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, PNG, atau WebP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
            'description.required' => 'Deskripsi kajian wajib diisi.',
            'description.min' => 'Deskripsi kajian minimal 10 karakter.',
            'category.required' => 'Kategori kajian wajib dipilih.',
            'category.in' => 'Kategori kajian tidak tersedia.',
            'status.required' => 'Status pelaksanaan wajib dipilih.',
            'status.in' => 'Status pelaksanaan tidak valid.',
        ];
    }
}
