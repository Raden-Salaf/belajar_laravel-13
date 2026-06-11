<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LatihanController extends Controller
{
    public function index()
    {
        // ini load website awal
        // return "selamat datang di website latihan";
        return view('latihan');

    }

    public function penjumlahan()
    {
        $tambah = 0;
        $title = 'Operasi Penjumlahan';

        return view('penjumlahan', compact('tambah'));
    }

    public function actionPenjumlahan(Request $request)
    {
        $angka1 = $request->input('angka1');
        $angka2 = $request->input('angka2');
        $tambah = $angka1 + $angka2;

        return view('penjumlahan', compact('tambah'));
    }

    public function pengurangan()
    {
        $kurang = 0;
        $title = 'Operasi Pengurangan';

        return view('pengurangan', compact('kurang'));
    }

    public function actionPengurangan(Request $request)
    {
        $angka1 = $request->input('angka1');
        $angka2 = $request->input('angka2');
        $kurang = $angka1 - $angka2;

        return view('pengurangan', compact('kurang'));
    }

    public function perkalian()
    {
        $kali = 0;
        $title = 'operasi perkalian';

        return view('perkalian', compact('kali'));

    }

    public function actionKali(Request $request)
    {
        $angka1 = $request->input('angka1');
        $angka2 = $request->input('angka2');
        $kali = $angka1 * $angka2;

        return view('perkalian', compact('kali'));
    }

    public function pembagian()
    {
        $bagi = 0;
        $title = 'operasi pembagian';

        return view('pembagian', compact('bagi'));
    }

    public function actionBagi(Request $request)
    {
        $angka1 = $request->input('angka1');
        $angka2 = $request->input('angka2');
        $bagi = $angka1 / $angka2;

        return view('pembagian', compact('bagi'));
    }
}
