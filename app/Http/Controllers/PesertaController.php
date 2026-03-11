<?php

namespace App\Http\Controllers;

use App\Models\PesertaPelatihan;
use Illuminate\Http\Request;

class PesertaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $peserta = PesertaPelatihan::all();
        return view('peserta.index', compact('peserta'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('peserta.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        PesertaPelatihan::create([
            'jurusan' => $request->jurusan,
            'gelombang' => $request->gelombang,
            'nama_lengkap' => $request->nama_lengkap,
            'nik' => $request->nik,
            'kartu_keluarga' => $request->kartu_keluarga,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'pendidikan_terakhir' => $request->pendidikan_terakhir,
            'nama_sekolah' => $request->nama_sekolah,
            'kejuruan' => $request->kejuruan,
            'nomer_hp' => $request->nomer_hp,
            'email' => $request->email,
            'aktivitas_saat_ini' => $request->aktivitas_saat_ini,
            'status' => $request->status,
        ]);

        return redirect()->route('pesertapelatihan.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $peserta = PesertaPelatihan::find($id);
        return view('peserta.edit', compact('peserta'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $peserta = PesertaPelatihan::find($id);

    $peserta->update([
        'jurusan' => $request->jurusan,
        'gelombang' => $request->gelombang,
        'nama_lengkap' => $request->nama_lengkap,
        'nik' => $request->nik,
        'kartu_keluarga' => $request->kartu_keluarga,
        'jenis_kelamin' => $request->jenis_kelamin,
        'tempat_lahir' => $request->tempat_lahir,
        'tanggal_lahir' => $request->tanggal_lahir,
        'pendidikan_terakhir' => $request->pendidikan_terakhir,
        'nama_sekolah' => $request->nama_sekolah,
        'kejuruan' => $request->kejuruan,
        'nomer_hp' => $request->nomer_hp,
        'email' => $request->email,
        'aktivitas_saat_ini' => $request->aktivitas_saat_ini,
        'status' => $request->status,
    ]);

    return redirect()->route('pesertapelatihan.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $peserta = PesertaPelatihan::find($id);
        $peserta->delete();

        return redirect()->route('pesertapelatihan.index');
    }
}
