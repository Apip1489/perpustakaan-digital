<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $members = Member::with('user')
            ->when($request->q, function ($q, $s) {
                $q->where('nomor_kartu_anggota', 'like', "%{$s}%")
                  ->orWhereHas('user', fn($u) => $u->where('nama', 'like', "%{$s}%"));
            })
            ->paginate(15);

        return view('members.index', compact('members'));
    }

    public function create()
    {
        return view('members.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'                => ['required', 'string', 'max:255'],
            'email'               => ['required', 'email', 'unique:users,email'],
            'password'            => ['required', 'min:6'],
            'nomor_kartu_anggota' => ['required', 'string', 'max:50', 'unique:members,nomor_kartu_anggota'],
            'limit_pinjam_buku'   => ['required', 'integer', 'min:0'],
            'jenis_kelamin'       => ['required', 'in:L,P'],
            'alamt'               => ['required', 'string'],
            'no_telepon'          => ['required', 'string', 'max:20'],
        ]);

        DB::transaction(function () use ($data) {
            $roleAnggota = Role::where('role', 'Anggota')->firstOrFail();

            $user = User::create([
                'nama'     => $data['nama'],
                'email'    => $data['email'],
                'password' => Hash::make($data['password']),
                'status'   => 'active',
                'role_id'  => $roleAnggota->id,
            ]);

            Member::create([
                'user_id'             => $user->id,
                'nomor_kartu_anggota' => $data['nomor_kartu_anggota'],
                'limit_pinjam_buku'   => $data['limit_pinjam_buku'],
                'jenis_kelamin'       => $data['jenis_kelamin'],
                'alamt'               => $data['alamt'],
                'no_telepon'          => $data['no_telepon'],
            ]);
        });

        return redirect()->route('members.index')->with('success', 'Anggota baru berhasil didaftarkan.');
    }

    public function edit(Member $member)
    {
        $member->load('user');
        return view('members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $data = $request->validate([
            'nama'              => ['required', 'string', 'max:255'],
            'status'            => ['required', 'in:active,inactive'],
            'limit_pinjam_buku' => ['required', 'integer', 'min:0'],
            'jenis_kelamin'     => ['required', 'in:L,P'],
            'alamt'             => ['required', 'string'],
            'no_telepon'        => ['required', 'string', 'max:20'],
        ]);

        DB::transaction(function () use ($member, $data) {
            $member->user->update([
                'nama'   => $data['nama'],
                'status' => $data['status'],
            ]);

            $member->update([
                'limit_pinjam_buku' => $data['limit_pinjam_buku'],
                'jenis_kelamin'     => $data['jenis_kelamin'],
                'alamt'             => $data['alamt'],
                'no_telepon'        => $data['no_telepon'],
            ]);
        });

        return redirect()->route('members.index')->with('success', 'Data anggota diperbarui.');
    }

    public function destroy(Member $member)
    {
        $member->user->delete();
        return back()->with('success', 'Akun anggota dinonaktifkan (soft delete).');
    }
}