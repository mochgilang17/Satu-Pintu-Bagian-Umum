<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Announcement;
use App\Models\Category;
use App\Models\Content;
use App\Models\Subcategory;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();

        $stats = [
            'owned_contents' => Content::where('created_by', $user->id)->count(),
            'owned_announcements' => Announcement::where('created_by', $user->id)->count(),
            'actions' => ActivityLog::where('user_id', $user->id)->count(),
        ];

        $recentActivity = ActivityLog::query()
            ->where('user_id', $user->id)
            ->latest('id')
            ->limit(10)
            ->get();

        return view('admin.profile.edit', compact('user', 'stats', 'recentActivity'));
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => [
                'required', 'string', 'email', 'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
        ], [], ['name' => 'nama', 'email' => 'email']);

        $user->update($data);

        ActivityLog::record('update', 'pengguna', 'mengubah profil sendiri');

        return redirect()
            ->route('admin.profile.edit')
            ->with('success', 'Profil Anda berhasil diperbarui.');
    }

    public function password(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'confirmed', Password::min(8), 'different:current_password'],
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
            'password.different' => 'Kata sandi baru harus berbeda dari kata sandi saat ini.',
        ], [
            'current_password' => 'kata sandi saat ini',
            'password' => 'kata sandi baru',
        ]);

        if (! Hash::check($data['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Kata sandi saat ini tidak sesuai.']);
        }

        $user->update(['password' => Hash::make($data['password'])]);

        ActivityLog::record('update', 'pengguna', 'mengubah kata sandi sendiri');

        return redirect()
            ->route('admin.profile.edit')
            ->with('success', 'Kata sandi berhasil diubah. Gunakan kata sandi baru pada sesi berikutnya.');
    }

    /**
     * Ringkasan isi portal untuk pengguna yang hanya berperan `user`
     * (tanpa hak pengelolaan).
     */
    public function overview(): View
    {
        $categories = Category::query()
            ->active()
            ->ordered()
            ->withCount([
                'contents as public_contents_count' => fn ($query) => $query->published()->where('access_level', Content::ACCESS_PUBLIC),
                'contents as internal_contents_count' => fn ($query) => $query->published()->where('access_level', Content::ACCESS_INTERNAL),
            ])
            ->get();

        $stats = [
            'categories' => $categories->count(),
            'subcategories' => Subcategory::count(),
            'contents_published' => Content::published()->count(),
            'contents_internal' => Content::published()->where('access_level', Content::ACCESS_INTERNAL)->count(),
            'files' => Content::whereNotNull('file_path')->published()->count(),
            'announcements' => Announcement::published()->count(),
        ];

        $recentContents = Content::query()
            ->published()
            ->with('category')
            ->latest('published_at')
            ->limit(8)
            ->get();

        $announcements = Announcement::query()
            ->published()
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('admin.overview', compact('categories', 'stats', 'recentContents', 'announcements'));
    }
}
