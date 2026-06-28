<?php

namespace App\Http\Controllers;

use App\Models\Matakuliah;
use App\Http\Requests\StoreMatakuliahRequest;
use App\Http\Requests\UpdateMatakuliahRequest;

class MatakuliahController extends Controller
{
    public function index()
    {
        $search = request('search');
        $matakuliahs = Matakuliah::when($search, function ($query, $search) {
            $query->where('kode_matakuliah', 'like', "%{$search}%")
                ->orWhere('nama_matakuliah', 'like', "%{$search}%");
        })->paginate(10)->withQueryString();

        return view('admin.matakuliah.index', compact('matakuliahs'));
    }

    public function create()
    {
        return view('admin.matakuliah.create');
    }

    public function store(StoreMatakuliahRequest $request)
    {
        Matakuliah::create($request->validated());
        return redirect()->route('matakuliah.index')->with('success', 'Data mata kuliah berhasil ditambahkan.');
    }

    public function show(Matakuliah $matakuliah)
    {
        return view('admin.matakuliah.show', compact('matakuliah'));
    }

    public function edit(Matakuliah $matakuliah)
    {
        return view('admin.matakuliah.edit', compact('matakuliah'));
    }

    public function update(UpdateMatakuliahRequest $request, Matakuliah $matakuliah)
    {
        $matakuliah->update($request->validated());
        return redirect()->route('matakuliah.index')->with('success', 'Data mata kuliah berhasil diperbarui.');
    }

    public function destroy(Matakuliah $matakuliah)
    {
        $matakuliah->delete();
        return redirect()->route('matakuliah.index')->with('success', 'Data mata kuliah berhasil dihapus.');
    }
}

