<?php

namespace App\Http\Controllers;

use App\Models\Instansi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InstansiController extends Controller
{
    public function index()
    {
        $instansi = Instansi::first();

        return view(
            'auth.admin.pengaturan.instansi',
            compact('instansi')
        );
    }

    public function update(Request $request)
    {
        $request->validate([
            'institusi' => 'nullable|max:17',
            'nama' => 'nullable|max:26',
            'alamat' => 'required',
            'pemimpin' => 'nullable|max:50',
            'nip' => 'nullable|max:18',
            'email' => 'required|email',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $instansi = Instansi::first();

        if (!$instansi) {
            $instansi = new Instansi();
            $instansi->id_user = Auth::id();
        }

        $instansi->institusi = $request->institusi;
        $instansi->nama = $request->nama;
        $instansi->alamat = $request->alamat;
        $instansi->pemimpin = $request->pemimpin;
        $instansi->nip = $request->nip;
        $instansi->email = $request->email;

        if ($request->hasFile('logo')) {

            $file = $request->file('logo');

            $namaFile = time().'_'.$file->getClientOriginalName();

            $file->move(
                public_path('logo_instansi'),
                $namaFile
            );

            $instansi->logo = $namaFile;
        }

        $instansi->save();

        return back()->with(
            'success',
            'Data instansi berhasil disimpan.'
        );
    }
}