<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Dosen;
use App\Models\Matakuliah;
use App\Http\Requests\StoreJadwalRequest;
use App\Http\Requests\UpdateJadwalRequest;
use Carbon\Carbon;

class JadwalController extends Controller
{
    public function index()
    {
        $search = request('search');
        $jadwals = Jadwal::with(['dosen', 'matakuliah'])->when($search, function ($query, $search) {
            $query->where('kelas', 'like', "%{$search}%")
                ->orWhere('hari', 'like', "%{$search}%")
                ->orWhereHas('matakuliah', function ($subquery) use ($search) {
                    $subquery->where('nama_matakuliah', 'like', "%{$search}%");
                })
                ->orWhereHas('dosen', function ($subquery) use ($search) {
                    $subquery->where('nama', 'like', "%{$search}%");
                });
        })->paginate(10)->withQueryString();

        return view('admin.jadwal.index', compact('jadwals'));
    }

    public function create()
    {
        $dosens = Dosen::all();
        $matakuliahs = Matakuliah::all();
        return view('admin.jadwal.create', compact('dosens', 'matakuliahs'));
    }

    public function store(StoreJadwalRequest $request)
    {
        $validated = $request->validated();
        $validated['jam'] = Carbon::createFromFormat('H:i', $validated['jam'])->format('H:i:00');
        Jadwal::create($validated);
        return redirect()->route('jadwal.index')->with('success', 'Data jadwal berhasil ditambahkan.');
    }

    public function show(Jadwal $jadwal)
    {
        return view('admin.jadwal.show', compact('jadwal'));
    }

    public function edit(Jadwal $jadwal)
    {
        $dosens = Dosen::all();
        $matakuliahs = Matakuliah::all();
        return view('admin.jadwal.edit', compact('jadwal', 'dosens', 'matakuliahs'));
    }

    public function update(UpdateJadwalRequest $request, Jadwal $jadwal)
    {
        $validated = $request->validated();
        $validated['jam'] = Carbon::createFromFormat('H:i', $validated['jam'])->format('H:i:00');
        $jadwal->update($validated);
        return redirect()->route('jadwal.index')->with('success', 'Data jadwal berhasil diperbarui.');
    }

    public function destroy(Jadwal $jadwal)
    {
        $jadwal->delete();
        return redirect()->route('jadwal.index')->with('success', 'Data jadwal berhasil dihapus.');
    }
}
