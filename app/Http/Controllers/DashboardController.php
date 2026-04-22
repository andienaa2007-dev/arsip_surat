<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Surat; // Pastikan model Surat dipanggil
use App\Models\Instansi; // Pastikan model Instansi dipanggil

class DashboardController extends Controller
{
public function index(Request $request)
{
    $totalSurat = Surat::count();
    $totalInstansi = Instansi::count();

    // Menambahkan fitur cari dan pagination
    $cari = $request->cari;
    $suratTerbaru = Surat::with('instansi')
        ->where('nomor_surat', 'like', "%" . $cari . "%")
        ->latest()
        ->paginate(5); // Menampilkan 5 data per halaman

    return view('dashboard', compact('totalSurat', 'totalInstansi', 'suratTerbaru'));
}
}