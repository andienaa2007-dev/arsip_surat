<?php

namespace App\Http\Controllers;
use App\Models\Instansi;
use Illuminate\Http\Request;

class InstansiController extends Controller
{
    public function index(Request $request)
{
    $query = Instansi::query();

    if ($request->has('cari')) {
        $query->where('nama_instansi', 'LIKE', '%' . $request->cari . '%')
              ->orWhere('alamat', 'LIKE', '%' . $request->cari . '%');
    }

    // Gunakan angka 2 dulu untuk ngetes
    $all_instansi = $query->paginate(2); 

    return view('instansi.index', compact('all_instansi'));
}

    public function store(Request $request) {
        Instansi::create($request->all());
        return redirect('/instansi')->with('sukses', 'Instansi berhasil ditambah!');
    }

    public function destroy($id) {
        Instansi::findOrFail($id)->delete();
        return redirect('/instansi')->with('sukses', 'Instansi berhasil dihapus!');
    }

    public function edit($id)
{
    $instansi = \App\Models\Instansi::findOrFail($id);
    return view('instansi.edit', compact('instansi'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'nama_instansi' => 'required',
        'alamat' => 'required',
    ]);

    $instansi = \App\Models\Instansi::findOrFail($id);
    $instansi->update($request->all());

    return redirect('/instansi')->with('sukses', 'Data Instansi berhasil diperbarui!');
}
}