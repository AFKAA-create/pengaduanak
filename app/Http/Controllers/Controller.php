<?php

namespace App\Http\Controllers;

abstract class Controller
{
    public function show($id)
{
    $pengaduan = Pengaduan::findOrFail($id);
    return view('pengaduan.detail', compact('pengaduan'));
}

}
