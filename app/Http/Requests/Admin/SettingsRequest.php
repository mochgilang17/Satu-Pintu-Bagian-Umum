<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SettingsRequest extends FormRequest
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
        return [
            'site_name' => ['required', 'string', 'max:120'],
            'site_tagline' => ['nullable', 'string', 'max:255'],
            'office_name' => ['nullable', 'string', 'max:160'],
            'address' => ['nullable', 'string', 'max:500'],
            'phone' => ['nullable', 'string', 'max:40'],
            'fax' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:255'],
            'vision' => ['nullable', 'string', 'max:1000'],
            'missions' => ['nullable', 'string', 'max:6000'],
            'copyright' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'site_name.required' => 'Nama portal wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'site_name' => 'nama portal',
            'site_tagline' => 'tagline',
            'office_name' => 'nama instansi',
            'address' => 'alamat',
            'phone' => 'telepon',
            'fax' => 'faks',
            'email' => 'email',
            'vision' => 'visi',
            'missions' => 'misi',
            'copyright' => 'hak cipta',
        ];
    }
}
