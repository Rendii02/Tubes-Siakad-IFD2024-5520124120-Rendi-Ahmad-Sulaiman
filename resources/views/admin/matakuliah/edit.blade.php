@extends('layouts.app')

@section('title', 'Edit Mata Kuliah')
@section('header', 'Edit Mata Kuliah')
@section('subheader', 'Perbarui data mata kuliah.')

@section('content')
<div class="max-w-3xl rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
    <form action="{{ route('matakuliah.update', $matakuliah) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium text-slate-700">Kode Mata Kuliah</label>
            <input type="text" name="kode_matakuliah" value="{{ old('kode_matakuliah', $matakuliah->kode_matakuliah) }}" class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-slate-500 focus:outline-none" placeholder="8 karakter">
            @error('kode_matakuliah')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700">Nama Mata Kuliah</label>
            <input type="text" name="nama_matakuliah" value="{{ old('nama_matakuliah', $matakuliah->nama_matakuliah) }}" class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-slate-500 focus:outline-none">
            @error('nama_matakuliah')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700">SKS</label>
            <input type="number" name="sks" value="{{ old('sks', $matakuliah->sks) }}" min="1" max="10" class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-slate-500 focus:outline-none">
            @error('sks')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
        </div>

        <div class="flex items-center gap-3 pt-4">
            <a href="{{ route('matakuliah.index') }}" class="rounded-2xl border border-slate-300 bg-slate-50 px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-100">Kembali</a>
            <button type="submit" class="rounded-2xl bg-slate-800 px-5 py-3 text-sm font-semibold text-white hover:bg-slate-900">Perbarui</button>
        </div>
    </form>
</div>
@endsection
