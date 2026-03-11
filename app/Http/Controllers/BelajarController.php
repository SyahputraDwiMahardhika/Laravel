<?php

namespace App\Http\Controllers;

//use App\Models\BelajarLaravel;
use Illuminate\Http\Request;

class BelajarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('belajar');
    }

    public function getSiswa()
    {
        $title = "Data Siswa";
        $siswa = [
            [
                'nama' => 'Bambang Pamungkas',
                'nilai' => 100,
            ],
            [
                'nama' => 'Klein',
                'nilai' => 100,
            ],
            [
                'nama' => 'Jamal',
                'nilai' => 20,
            ]
            ];
        return view('siswa', compact('title', 'siswa'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tambah-siswa');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $nama = $request->nama;
    $nilai = $request->nilai;
    $status = $nilai >= 75 ? 'lulus':'tidak lulus';
    // contoh sementara (tanpa database)
    return "Siswa $nama dengan nilai $nilai dinyatakan $status";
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
