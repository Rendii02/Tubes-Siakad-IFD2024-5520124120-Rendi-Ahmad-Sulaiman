<?php

namespace App\Http\Controllers;

use App\Models\Krs;
use App\Models\Matakuliah;
use App\Http\Requests\StoreKrsRequest;
use Barryvdh\DomPDF\Facade\Pdf;

class KrsController extends Controller
{
    public function index()
    {
        $npm = auth()->user()->npm;
        $krs = Krs::with('matakuliah')->where('npm', $npm)->paginate(10);
        $matakuliahs = Matakuliah::orderBy('nama_matakuliah')->get();

        return view('mahasiswa.krs.index', compact('krs', 'matakuliahs'));
    }

    public function store(StoreKrsRequest $request)
    {
        $npm = auth()->user()->npm;
        $validated = $request->validated();
        $validated['npm'] = $npm;

        Krs::create($validated);
        return redirect()->route('krs.index')->with('success', 'Mata kuliah berhasil ditambahkan ke KRS.');
    }

    public function destroy(Krs $kr)
    {
        if ($kr->npm !== auth()->user()->npm) {
            abort(403, 'Anda tidak memiliki akses.');
        }

        $kr->delete();
        return redirect()->route('krs.index')->with('success', 'Mata kuliah berhasil dihapus dari KRS.');
    }

    public function exportPdf()
    {
        $npm = auth()->user()->npm;
        $krs = Krs::with('matakuliah')->where('npm', $npm)->get();
        $user = auth()->user();

        $pdf = Pdf::loadView('mahasiswa.krs.pdf', compact('krs', 'user'));

        $fileName = 'KRS_' . ($user->npm ?? 'student') . '.pdf';
        return $pdf->download($fileName);
    }
}
