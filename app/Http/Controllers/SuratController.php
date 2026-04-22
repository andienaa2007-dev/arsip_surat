<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Surat;
use App\Models\Instansi;
use Illuminate\Support\Facades\File;

class SuratController extends Controller
{
    
    public function index(Request $request)
    {
        $all_surat = Surat::with('instansi');

        if ($request->has('cari')) {
            $cari = $request->cari;
            $all_surat->where(function ($query) use ($cari) {
                $query->where('nomor_surat', 'LIKE', '%' . $cari . '%')
                    ->orWhere('perihal', 'LIKE', '%' . $cari . '%')
                    ->orWhereHas('instansi', function ($q) use ($cari) {
                        $q->where('nama_instansi', 'LIKE', '%' . $cari . '%');
                    });
            });
        }

        $all_surat = $all_surat->latest()->paginate(10);
        return view('surat.index', compact('all_surat'));
    }

    
    public function masuk()
    {
        $all_surat = Surat::where('jenis', 'masuk')->with('instansi')->latest()->paginate(10);
        return view('surat.masuk', compact('all_surat'));
    }

    
    public function keluar()
    {
        $all_surat = Surat::where('jenis', 'keluar')->with('instansi')->latest()->paginate(10);
        return view('surat.keluar', compact('all_surat'));
    }

    
    public function create()
    {
        $instansis = Instansi::all();
        return view('surat.create', compact('instansis'));
    }

   
    public function store(Request $request)
    {
        $request->validate([
            'nomor_surat' => 'required',
            'instansi_id' => 'required',
            'perihal' => 'required',
            'tanggal_surat' => 'required',
            'jenis' => 'required|in:masuk,keluar',
            'file_surat' => 'nullable|mimes:pdf|max:2048',
        ]);

        $data = $request->all();
        $data['pengirim'] = '-';

        if ($request->hasFile('file_surat')) {
            $file = $request->file('file_surat');
            $nama_file = time() . "_" . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $nama_file);
            $data['file_surat'] = $nama_file;
        }

        Surat::create($data);

        return redirect('/surat')->with('sukses', 'Surat Berhasil Diarsipkan!');
    }

    
    public function edit($id)
    {
        $surat = Surat::findOrFail($id);
        $instansis = Instansi::all();
        return view('surat.edit', compact('surat', 'instansis'));
    }

    
    public function update(Request $request, $id)
    {
        $surat = Surat::findOrFail($id);

        $request->validate([
            'nomor_surat' => 'required',
            'instansi_id' => 'required',
            'perihal' => 'required',
            'tanggal_surat' => 'required',
            'file_surat' => 'nullable|mimes:pdf|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('file_surat')) {
            // Hapus file lama jika ada
            if ($surat->file_surat && File::exists(public_path('uploads/' . $surat->file_surat))) {
                File::delete(public_path('uploads/' . $surat->file_surat));
            }

            $file = $request->file('file_surat');
            $nama_file = time() . "_" . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $nama_file);
            $data['file_surat'] = $nama_file;
        }

        $surat->update($data);

        return redirect('/surat')->with('sukses', 'Data Surat Berhasil Diperbarui!');
    }

  
    public function destroy($id)
    {
        $surat = Surat::findOrFail($id);

        
        if ($surat->file_surat && File::exists(public_path('uploads/' . $surat->file_surat))) {
            File::delete(public_path('uploads/' . $surat->file_surat));
        }

        $surat->delete();

        return redirect()->back()->with('sukses', 'Arsip Surat Berhasil Dihapus!');
    }
}