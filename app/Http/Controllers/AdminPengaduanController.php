<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;

class AdminPengaduanController extends Controller
{
    // =========================
    // DASHBOARD ADMIN
    // =========================
    public function dashboard()
    {
        $total = Pengaduan::count();
        $menunggu = Pengaduan::where('status', 'menunggu')->count();
        $proses = Pengaduan::where('status', 'proses')->count();
        $selesai = Pengaduan::where('status', 'selesai')->count();
        $ditolak = Pengaduan::where('status', 'ditolak')->count();

        // ambil 5 data terbaru
        $latest = Pengaduan::with('user')->latest()->limit(5)->get();

        return view('admin.dashboard', compact(
            'total',
            'menunggu',
            'proses',
            'selesai',
            'ditolak',
            'latest'
        ));
    }


    // =========================
    // MENAMPILKAN DATA PENGADUAN
    // =========================
   public function index(Request $request)
{
    $query = Pengaduan::with('user')->latest();

    // ✅ FILTER STATUS
    if ($request->status) {
        $query->where('status', $request->status);
    }

    // ✅ PAGINATION
    $pengaduans = $query->paginate(5);

    return view('admin.pengaduan.index', compact('pengaduans'));
}

    // =========================
    // DETAIL PENGADUAN
    // =========================
    public function show($id)
    {
        $pengaduan = Pengaduan::with('user')->findOrFail($id);

        return view('admin.pengaduan.show', compact('pengaduan'));
    }


    // =========================
    // UPDATE STATUS
    // =========================
  public function update(Request $request, $id)
{
    $pengaduan = Pengaduan::findOrFail($id);

    $pengaduan->status = $request->status;
    $pengaduan->tanggapan_admin = $request->tanggapan_admin;
    $pengaduan->save();

    return redirect()->route('admin.pengaduan.show', $id)
        ->with('success', 'Tanggapan berhasil disimpan!');
}


    // =========================
    // HAPUS DATA
    // =========================
    public function destroy($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);

        $pengaduan->delete();

        // 🔥 FIX ROUTE
        return redirect()->route('admin.pengaduan.index')
            ->with('success', 'Data berhasil dihapus');
    }
}