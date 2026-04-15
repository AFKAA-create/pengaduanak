<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;
use Illuminate\Support\Facades\Storage;

class SiswaPengaduanController extends Controller
{
    // =========================
    // DASHBOARD SISWA
    // =========================
    public function dashboard()
{
    $total = Pengaduan::where('user_id', session('user_id'))->count();
    $menunggu = Pengaduan::where('user_id', session('user_id'))->where('status', 'menunggu')->count();
    $proses = Pengaduan::where('user_id', session('user_id'))->where('status', 'proses')->count();
    $selesai = Pengaduan::where('user_id', session('user_id'))->where('status', 'selesai')->count();
    $ditolak = Pengaduan::where('user_id', session('user_id'))->where('status', 'ditolak')->count();

    $latest = Pengaduan::where('user_id', session('user_id'))
                ->latest()
                ->limit(5)
                ->get();

    return view('siswa.dashboard', compact(
        'total',
        'menunggu',
        'proses',
        'selesai',
        'ditolak',
        'latest'
    ));
}


    // =========================
    // TAMPILKAN DATA PENGADUAN
    // =========================
    public function index()
    {
        $pengaduans = Pengaduan::where('user_id', session('user_id'))
                        ->latest()
                        ->get();

        return view('siswa.pengaduan.index', compact('pengaduans'));
    }

    // =========================
    // FORM TAMBAH PENGADUAN
    // =========================
    public function create()
    {
        return view('siswa.pengaduan.create');
    }

    // =========================
    // SIMPAN PENGADUAN
    // =========================
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string',
            'lokasi' => 'required|string',
            'deskripsi' => 'required|string',
            'foto' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $foto = $request->file('foto')->store('pengaduan', 'public');

        Pengaduan::create([
            'user_id' => session('user_id'),
            'judul' => $request->judul,
            'kategori' => $request->kategori,
            'lokasi' => $request->lokasi,
            'deskripsi' => $request->deskripsi,
            'foto' => $foto,
            'status' => 'menunggu'
        ]);

        return redirect()->route('siswa.pengaduan.index')
            ->with('success', 'Pengaduan berhasil dikirim');
    }

    // =========================
    // DETAIL
    // =========================
    public function show($id)
    {
        $pengaduan = Pengaduan::where('user_id', session('user_id'))
                        ->findOrFail($id);

        return view('siswa.pengaduan.show', compact('pengaduan'));
    }

    // =========================
    // HAPUS PENGADUAN
    // =========================
    public function destroy($id)
    {
        $pengaduan = Pengaduan::where('user_id', session('user_id'))
                        ->findOrFail($id);

        // hapus foto
        if ($pengaduan->foto) {
            Storage::disk('public')->delete($pengaduan->foto);
        }

        // hapus data
        $pengaduan->delete();

        return redirect()->route('siswa.pengaduan.index')
            ->with('success', 'Data berhasil dihapus');
    }
}