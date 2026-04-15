<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;

class PengaduanController extends Controller
{
    // tampilkan data
   public function index()
{
    $pengaduan = \App\Models\Pengaduan::latest()->get();
    return view('admin.pengaduan.index', compact('pengaduan'));
}
    // halaman edit
    public function edit($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);
        return view('admin.pengaduan.edit', compact('pengaduan'));
    }

    // update data
    public function update(Request $request, $id)
    {
        $pengaduan = Pengaduan::findOrFail($id);

        $pengaduan->update([
            'nama' => $request->nama,
            'judul' => $request->judul,
            'status' => $request->status,
        ]);

        return redirect()->route('pengaduan.index')
            ->with('success', 'Data berhasil diupdate');
    }
}