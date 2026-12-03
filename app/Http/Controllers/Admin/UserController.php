<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRequest;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $q = $request->string('q')->trim()->toString();
        $role = $request->string('role')->toString();

        $users = User::query()
            ->when(in_array($role, ['admin', 'user'], true), fn ($query) => $query->where('role', $role))
            ->when($q !== '', fn ($query) => $query->where(fn ($builder) => $builder
                ->where('name', 'like', '%'.$q.'%')
                ->orWhere('email', 'like', '%'.$q.'%')))
            ->orderBy('role')
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'q', 'role'));
    }

    public function create(): View
    {
        $user = new User([
            'role' => User::ROLE_USER,
            'is_active' => true,
        ]);

        return view('admin.users.create', compact('user'));
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        ActivityLog::record('create', 'pengguna', 'menambah pengguna "'.$user->email.'"', $user);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna "'.$user->email.'" berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();

        $payload = [
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'is_active' => $request->boolean('is_active'),
        ];

        if (! empty($data['password'])) {
            $payload['password'] = Hash::make($data['password']);
        }

        $user->update($payload);

        ActivityLog::record('update', 'pengguna', 'mengubah pengguna "'.$user->email.'"', $user);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Perubahan pada pengguna "'.$user->email.'" disimpan.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        if ($user->isAdmin() && User::where('role', User::ROLE_ADMIN)->count() <= 1) {
            return back()->with('error', 'Minimal harus ada satu administrator aktif.');
        }

        $email = $user->email;
        $user->delete();

        ActivityLog::record('delete', 'pengguna', 'menghapus pengguna "'.$email.'"');

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Pengguna "'.$email.'" dihapus.');
    }
}
