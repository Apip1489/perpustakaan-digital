<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    private function petugasRoleId(): int
    {
        return (int) Role::where('role', 'Petugas')->value('id');
    }

    private function ensurePetugas(User $user): void
    {
        $petugasId = $this->petugasRoleId();
        abort_if($user->role_id !== $petugasId, 403, 'Hanya data Petugas yang dapat dikelola di halaman ini.');
    }

    public function index()
    {
        $petugasId = $this->petugasRoleId();

        $users = User::with('role')
            ->where('role_id', $petugasId)
            ->orderBy('nama')
            ->paginate(15);

        return view('users.index', compact('users'));
    }

    public function store(Request $request)
    {
        $petugasId = $this->petugasRoleId();
        abort_if(! $petugasId, 500, 'Role Petugas belum tersedia di database.');

        $data = $request->validate([
            'nama'     => ['required', 'string', 'max:150'],
            'email'    => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'status'   => ['required', Rule::in(['active', 'inactive'])],
        ]);

        User::create([
            'nama'     => $data['nama'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'role_id'  => $petugasId,
            'status'   => $data['status'],
        ]);

        return back()->with('success', 'Akun petugas berhasil ditambahkan.');
    }

    public function update(Request $request, User $user)
    {
        $this->ensurePetugas($user);
        $petugasId = $this->petugasRoleId();

        $data = $request->validate([
            'nama'     => ['required', 'string', 'max:150'],
            'email'    => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:6'],
            'status'   => ['required', Rule::in(['active', 'inactive'])],
        ]);

        $payload = [
            'nama'    => $data['nama'],
            'email'   => $data['email'],
            'role_id' => $petugasId,
            'status'  => $data['status'],
        ];

        if (! empty($data['password'])) {
            $payload['password'] = Hash::make($data['password']);
        }

        $user->update($payload);

        return back()->with('success', 'Data petugas diperbarui.');
    }

    public function destroy(User $user)
    {
        $this->ensurePetugas($user);

        $user->delete();

        return back()->with('success', 'Akun petugas dihapus.');
    }
}