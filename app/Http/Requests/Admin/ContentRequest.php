<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class ContentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $content = $this->route('content');

        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'subcategory_id' => ['nullable', 'integer', 'exists:subcategories,id'],
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:220', 'regex:/^[a-z0-9\-]*$/', Rule::unique('contents', 'slug')->ignore($content?->id)],
            'description' => ['nullable', 'string', 'max:1000'],
            'content_type' => ['required', Rule::in(['link', 'document', 'information'])],

            'external_url' => ['nullable', 'string', 'max:500'],
            'drive_id' => ['nullable', 'string', 'max:120', 'regex:/^[A-Za-z0-9_\-]*$/'],
            'body' => ['nullable', 'string'],

            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,csv,txt,jpg,jpeg,png,webp', 'max:10240'],

            'access_level' => ['required', Rule::in(['public', 'internal'])],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'published_at' => ['nullable', 'date'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $type = (string) $this->input('content_type');
            $creating = $this->isMethod('POST');
            $content = $this->route('content');
            $hasFile = $this->hasFile('file');
            $hasExistingFile = $creating ? false : (bool) $content?->file_path;

            // Kategori induk harus sesuai dengan subkategori yang dipilih
            $categoryId = $this->input('category_id');
            $subcategoryId = $this->input('subcategory_id');

            if ($categoryId && $subcategoryId) {
                $belongs = \App\Models\Subcategory::query()
                    ->whereKey($subcategoryId)
                    ->where('category_id', $categoryId)
                    ->exists();

                if (! $belongs) {
                    $validator->errors()->add('subcategory_id', 'Subkategori harus berasal dari kategori yang dipilih.');
                }
            }

            if ($type === 'link' && ! trim((string) $this->input('external_url', ''))) {
                $validator->errors()->add('external_url', 'Tautan wajib diisi untuk jenis Tautan.');
            }

            if ($type === 'link' && trim((string) $this->input('external_url', '')) !== '') {
                $url = trim((string) $this->input('external_url'));

                if (filter_var($url, FILTER_VALIDATE_URL) === false) {
                    $validator->errors()->add('external_url', 'Format tautan tidak valid.');
                } elseif (! in_array(parse_url($url, PHP_URL_SCHEME), ['http', 'https'], true)) {
                    $validator->errors()->add('external_url', 'Tautan harus diawali http:// atau https://');
                }
            }

            if ($type === 'information' && trim((string) $this->input('body', '')) === '') {
                $validator->errors()->add('body', 'Isi informasi wajib diisi untuk jenis Informasi.');
            }

            if ($type === 'document' && $creating && ! $hasFile) {
                $validator->errors()->add('file', 'Berkas wajib diunggah untuk jenis Dokumen.');
            }

            if ($type !== 'document' && $hasFile) {
                $validator->errors()->add('file', 'Berkas hanya dapat diunggah untuk jenis Dokumen.');
            }

            if ($type === 'document' && ! $hasFile && ! $hasExistingFile) {
                $validator->errors()->add('file', 'Berkas dokumen belum tersedia.');
            }
        });
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori tidak ditemukan.',
            'title.required' => 'Judul wajib diisi.',
            'title.max' => 'Judul maksimal 200 karakter.',
            'slug.regex' => 'Slug hanya boleh berisi huruf kecil, angka, dan tanda hubung.',
            'slug.unique' => 'Slug tersebut sudah dipakai konten lain.',
            'file.mimes' => 'Berkas harus berformat PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, CSV, TXT, JPG, JPEG, PNG, atau WEBP.',
            'file.max' => 'Ukuran berkas maksimal 10 MB.',
            'file.required' => 'Berkas wajib diunggah untuk jenis Dokumen.',
            'external_url.required' => 'Tautan wajib diisi untuk jenis Tautan.',
            'body.required' => 'Isi informasi wajib diisi untuk jenis Informasi.',
            'published_at.date' => 'Format tanggal terbit tidak valid.',
            'access_level.in' => 'Tingkat akses tidak valid.',
            'status.in' => 'Status tidak valid.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'category_id' => 'kategori',
            'subcategory_id' => 'subkategori',
            'title' => 'judul',
            'slug' => 'slug',
            'description' => 'deskripsi',
            'content_type' => 'jenis konten',
            'external_url' => 'tautan',
            'drive_id' => 'ID Drive',
            'body' => 'isi informasi',
            'file' => 'berkas',
            'access_level' => 'tingkat akses',
            'status' => 'status',
            'published_at' => 'tanggal terbit',
        ];
    }
}
