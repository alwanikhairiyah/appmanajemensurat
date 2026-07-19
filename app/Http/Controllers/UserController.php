<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Jabatan;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::whereIn('role', [
            'pegawai',
            'pejabat'
        ]);

        if ($request->search) {

            $query->where(function ($q) use ($request) {

                $q->where('nama', 'like',
                    '%' . $request->search . '%')

                  ->orWhere('username', 'like',
                    '%' . $request->search . '%');

            });
        }

        $users = $query
                    ->orderBy('nama')
                    ->paginate(10);

        return view(
            'auth.admin.pengaturan.user.index',
            compact('users')
        );
    }

    public function create()
{
    $jabatan = Jabatan::all();

    return view(
        'auth.admin.pengaturan.user.create',
        compact('jabatan')
    );
}

public function store(Request $request)
{
    $request->validate([
        'username' => 'required|unique:tbl_user,username',
        'nama'     => 'required',
        'nip'      => 'nullable|max:18',
        'email'    => 'nullable|email',
        'no_hp' => 'nullable|max:20',
        'password' => 'required|min:6',
        'role'     => 'required|in:pegawai,pejabat'
    ]);

    $user = User::create([
    'username'   => $request->username,
    'nama'       => $request->nama,
    'nip'        => $request->nip,
    'email'      => $request->email,
    'id_jabatan' => $request->role == 'pejabat'
                        ? $request->id_jabatan
                        : null,
    'role'       => $request->role,
    'password'   => Hash::make($request->password),
]);

if ($request->filled('id_jabatan')) {

    Jabatan::where('id_jabatan', $request->id_jabatan)
        ->update([
            'no_hp' => $request->no_hp
        ]);
}

return redirect()
    ->route('user.index')
    ->with(
        'success',
        'User berhasil ditambahkan.'
    );
}

public function edit($id)
{
    $user = User::findOrFail($id);

    return view(
        'auth.admin.pengaturan.user.edit',
        compact('user')
    );
}

public function update(Request $request, $id)
{
    $user = User::findOrFail($id);

    $request->validate([
        'username' => 'required|unique:tbl_user,username,' . $id . ',id_user',
        'nama'     => 'required',
        'nip'      => 'nullable|max:18',
        'email'    => 'nullable|email',
        'role'     => 'required|in:pegawai,pejabat',
        'id_jabatan' => 'required_if:role,pejabat|nullable|exists:tbl_jabatan,id_jabatan',
    ]);

    $user->username = $request->username;
    $user->nama = $request->nama;
    $user->nip = $request->nip;
    $user->email = $request->email;
    $user->role = $request->role;

    // Jika bukan pejabat, id_jabatan dikosongkan
    $user->id_jabatan = $request->role == 'pejabat'
        ? $request->id_jabatan
        : null;

    if ($request->filled('password')) {
        $user->password = bcrypt($request->password);
    }

    $user->save();

    // Simpan No HP ke tbl_jabatan
    if ($request->role == 'pejabat' &&
        $request->filled('id_jabatan') &&
        $request->filled('no_hp')) {

        Jabatan::where('id_jabatan', $request->id_jabatan)
            ->update([
                'no_hp' => $request->no_hp
            ]);
    }

    return redirect()
        ->route('user.index')
        ->with('success', 'User berhasil diupdate.');
}

public function destroy($id)
{
    $user = User::findOrFail($id);

    $user->delete();

    return redirect()
        ->route('user.index')
        ->with(
            'success',
            'User berhasil dihapus.'
        );
}

}