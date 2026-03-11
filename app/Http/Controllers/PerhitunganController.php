<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PerhitunganController extends Controller
{

    function index()
    {
        return view('balok.lp_balok');
    }
    //volume kubus
    function indexVk()
    {
        return view('kubus.vkubus');
    }

    //luas permukaan tabung
    function indexLt()
    {
        return view('tabung.ltabung');
    }
    //volume tabung
    function indexvt()
    {
        return view('tabung.vtabung');
    }
    //volume limas
    function indexvl()
    {
        return view('tabung.vtabung');
    }
    //
    function store(Request $request)
    {

        $angka1 = $request->angka1;
        $angka2 = $request->angka2;
        $operator = $request->operator;

        switch ($operator) {
            case '+':
                $hasil = $angka1 + $angka2;
                break;
            case '-':
                $hasil = $angka1 - $angka2;
                break;
            case '*':
                $hasil = $angka1 * $angka2;
                break;
            case '/':
                if ($angka2 == 0) {
                    return back()->with('Error , Tidak bisa dibagi 0');
                }
                $hasil = $angka1 / $angka2;
                break;
            default:
                # code...
                break;
        }
        return view('perhitungan.index', compact('hasil'));
    }

    function storeLpkubus(Request $request)
    {
        $s = $request->sisi;
        $hasil = 6 * $s * $s;

        return view('balok.lp_balok', compact('hasil'));
    }
    //volume kubus
    function storeVkubus(Request $request)
    {
        $s = $request->sisi;
        $hasil = $s * $s * $s;

        return view('kubus.vkubus', compact('hasil'));
    }

    //luas permukaan tabung
    function storeltabung(Request $request)
    {
        $j = $request->jarijari;
        $t = $request->tinggi;
        $pi = 3.14;

        $hasil = 2 * $pi * $j * ($j + $t);

        return view('tabung.ltabung', compact('hasil'));
    }
    //volume tabung
    function storevtabung(Request $request)
    {
        $j = $request->jarijari;
        $t = $request->tinggi;
        $pi = 3.14;

        $hasil = $pi * $j * $j * $t;

        return view('tabung.vtabung', compact('hasil'));
    }
}
