@extends('layouts.app')

@section('title', 'Edit Mahasiswa')
@section('header', 'Edit Mahasiswa')
@section('subheader', 'Perbarui data mahasiswa.')

@section('content')
<div class="max-w-3xl rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
    <form action="{{ route('mahasiswa.update', $mahasiswa) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium text-slate-700">NPM</label>
            <input type="text" name="npm" value="{{ old('npm', $mahasiswa->npm) }}" class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-slate-500 focus:outline-none">
            @error('npm')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700">Nama</label>
            <input type="text" name="nama" value="{{ old('nama', $mahasiswa->nama) }}" class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-slate-500 focus:outline-none">
            @error('nama')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700">Dosen Wali (NIDN)</label>
            <input type="text" name="nidn" value="{{ old('nidn', $mahasiswa->nidn) }}" class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-slate-500 focus:outline-none" placeholder="1234567890">
            @error('nidn')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
        </div>

        <div class="flex items-center gap-3 pt-4">
            <a href="{{ route('mahasiswa.index') }}" class="rounded-2xl border border-slate-300 bg-slate-50 px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-100">Kembali</a>
            <button type="submit" class="rounded-2xl bg-slate-800 px-5 py-3 text-sm font-semibold text-white hover:bg-slate-900">Perbarui</button>
        </div>
    </form>
</div>
@endsection
