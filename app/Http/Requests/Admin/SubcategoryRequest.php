<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SubcategoryRequest extends FormRequest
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
        $subcategory = $this->route('subcategory');

        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:140', 'regex:/^[a-z0-9\-]*$/', Rule::unique('subcategories', 'slug')->ignore($subcategory?->id)],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori induk wajib dipilih.',
            'category_id.exists' => 'Kategori induk tidak ditemukan.',
            'name.required' => 'Nama subkategori wajib diisi.',
            'name.max' => 'Nama subkategori maksimal 120 karakter.',
            'slug.regex' => 'Slug hanya boleh berisi huruf kecil, angka, dan tanda hubung.',
            'slug.unique' => 'Slug tersebut sudah dipakai subkategori lain.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'category_id' => 'kategori induk',
            'name' => 'nama subkategori',
            'slug' => 'slug',
            'description' => 'deskripsi',
            'sort_order' => 'urutan',
            'is_active' => 'status aktif',
        ];
    }
}
