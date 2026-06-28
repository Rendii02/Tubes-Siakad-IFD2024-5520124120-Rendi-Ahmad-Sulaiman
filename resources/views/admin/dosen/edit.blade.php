@extends('layouts.app')

@section('title', 'Edit Dosen')
@section('header', 'Edit Dosen')
@section('subheader', 'Perbarui informasi dosen.')

@section('content')
<div class="max-w-3xl rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
    <form action="{{ route('dosen.update', $dosen) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium text-slate-700">NIDN</label>
            <input
                type="text"
                name="nidn"
                value="{{ old('nidn', $dosen->nidn) }}"
                class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-slate-500 focus:outline-none"
            >
            @error('nidn')
                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700">Nama</label>
            <input
                type="text"
                name="nama"
                value="{{ old('nama', $dosen->nama) }}"
                class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-slate-500 focus:outline-none"
            >
            @error('nama')
                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center gap-3 pt-4">
            <a href="{{ route('dosen.index') }}" class="rounded-2xl border border-slate-300 bg-slate-50 px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-100">Kembali</a>
            <button type="submit" class="rounded-2xl bg-slate-800 px-5 py-3 text-sm font-semibold text-white hover:bg-slate-900">Perbarui</button>
        </div>
    </form>
</div>
@endsection
