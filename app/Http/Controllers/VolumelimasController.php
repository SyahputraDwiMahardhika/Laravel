<?php

namespace App\Http\Controllers;

use App\Models\Limas;
use Illuminate\Http\Request;

class VolumelimasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $limas = Limas::all();
        return view('limas.index', compact('limas'));
        //return view('limas.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('limas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'luas_alas' => 'required|numeric|min:1',
            'tinggi' => 'required|numeric|min:1',
        ]);
        $l = $request->luas_alas;
        $t = $request->tinggi;


        $hasil = 1 / 3 * $l * $t;

        Limas::create([
            'luas_alas' => $l,
            'tinggi' => $t,
            'hasil' => $hasil
        ]);
        return redirect()->route('volumelimas.index');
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
        $limas = Limas::find($id);
        return view('limas.edit', compact('limas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $limas = Limas::find($id);
        $request->validate([
            'luas_alas' => 'required|numeric|min:1',
            'tinggi' => 'required|numeric|min:1',
        ]);
        $limas->luas_alas = $request->luas_alas;
        $limas->tinggi = $request->tinggi;
        $limas->hasil = (1 / 3) * $request->luas_alas * $request->tinggi;

        $limas->update();

        return redirect()->route('volumelimas.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $limas = Limas::find($id);
        $limas->delete();

        return redirect()->route('volumelimas.index');
    }
}
