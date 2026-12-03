<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SettingsRequest;
use App\Models\ActivityLog;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingController extends Controller
{
    private const KEYS = [
        'site_name',
        'site_tagline',
        'office_name',
        'address',
        'phone',
        'fax',
        'email',
        'vision',
        'copyright',
    ];

    public function index(): View
    {
        $settings = Setting::allCached();

        $missions = Setting::array('missions');
        $missionsText = implode("\n", $missions);

        return view('admin.settings.index', compact('settings', 'missionsText'));
    }

    public function update(SettingsRequest $request): RedirectResponse
    {
        $data = $request->validated();

        foreach (self::KEYS as $key) {
            Setting::put($key, $data[$key] ?? '', 'situs');
        }

        $missions = array_values(array_filter(array_map('trim', explode("\n", (string) ($data['missions'] ?? '')))));
        Setting::put('missions', $missions, 'situs');

        ActivityLog::record('update', 'pengaturan', 'mengubah pengaturan situs');

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Pengaturan situs berhasil disimpan.');
    }
}
