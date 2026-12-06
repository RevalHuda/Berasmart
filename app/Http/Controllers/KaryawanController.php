<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class KaryawanController extends Controller
{
    public function index()
    {
        abort_unless(Auth::check() && Auth::user()->isOwner(), 403);

        $karyawans = User::query()
            ->where('role', User::ROLE_KARYAWAN_TOKO)
            ->orderBy('name')
            ->paginate(10);

        return view('karyawan.index', compact('karyawans'));
    }

    public function create()
    {
        abort_unless(Auth::check() && Auth::user()->isOwner(), 403);

        return view('karyawan.create');
    }

    public function store(Request $request)
    {
        abort_unless(Auth::check() && Auth::user()->isOwner(), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => User::ROLE_KARYAWAN_TOKO,
        ]);

        return redirect()->route('karyawan.index')
            ->with('success', 'Akun karyawan toko berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        abort_unless(Auth::check() && Auth::user()->isOwner(), 403);

        if (! $user->isKaryawanToko()) {
            abort(404);
        }

        return view('karyawan.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        abort_unless(Auth::check() && Auth::user()->isOwner(), 403);

        if (! $user->isKaryawanToko()) {
            abort(404);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $user->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        if ($request->filled('password')) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('karyawan.index')
            ->with('success', 'Data karyawan toko berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        abort_unless(Auth::check() && Auth::user()->isOwner(), 403);

        if (! $user->isKaryawanToko()) {
            abort(404);
        }

        if ($user->id === Auth::id()) {
            throw ValidationException::withMessages([
                'karyawan' => 'Akun Anda tidak dapat dihapus dari pengelolaan karyawan.',
            ]);
        }

        $user->delete();

        return redirect()->route('karyawan.index')
            ->with('success', 'Akun karyawan toko berhasil dihapus.');
    }
}
