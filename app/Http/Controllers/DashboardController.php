<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->user()->isAdmin()) {
            $stats = [
                'dosen' => \App\Models\Dosen::count(),
                'mahasiswa' => \App\Models\Mahasiswa::count(),
                'matakuliah' => \App\Models\Matakuliah::count(),
                'jadwal' => \App\Models\Jadwal::count(),
            ];
            return view('admin.dashboard', compact('stats'));
        } else {
            $mahasiswa = \App\Models\Mahasiswa::where('npm', auth()->user()->npm)->first();
            $krs = $mahasiswa->matakuliah()->get() ?? collect();
            $jadwal = \App\Models\Jadwal::all();
            return view('mahasiswa.dashboard', compact('mahasiswa', 'krs', 'jadwal'));
        }
    }
}
