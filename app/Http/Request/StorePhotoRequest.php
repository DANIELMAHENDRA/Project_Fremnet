<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StorePhotoRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Hanya admin yang login boleh upload
        return Auth::guard('admin')->check();
    }

    public function rules(): array
    {
        return [
            'title'        => ['required', 'string', 'max:255'],
            'category_id'  => ['required', 'integer', 'exists:categories,id'],
            'description'  => ['nullable', 'string', 'max:2000'],
            'is_published' => ['boolean'],
            'tags'         => ['nullable', 'array', 'max:10'],
            'tags.*'       => ['string', 'max:50'],

            // Validasi file foto — hanya gambar, max 20MB
            'photo' => [
                'required',
                'file',
                'mimes:jpeg,jpg,png,webp',
                'max:20480',              // 20MB dalam KB
                'dimensions:min_width=800,min_height=600', // minimal resolusi
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'photo.required'              => 'File foto wajib diupload.',
            'photo.mimes'                 => 'Format foto harus JPEG, PNG, atau WebP.',
            'photo.max'                   => 'Ukuran foto maksimal 20MB.',
            'photo.dimensions'            => 'Resolusi foto minimal 800x600 pixel.',
            'category_id.exists'          => 'Kategori tidak ditemukan.',
            'title.required'              => 'Judul foto wajib diisi.',
        ];
    }
}
