@extends('layouts.app')

@section('title', 'Detail Jadwal')
@section('header', 'Detail Jadwal')
@section('subheader', 'Informasi jadwal perkuliahan.')

@section('content')
<div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
    <div class="grid gap-6 lg:grid-cols-2">
        <div class="space-y-4 rounded-3xl bg-slate-50 p-6">
            <div>
                <p class="text-sm text-slate-500">Mata Kuliah</p>
                <p class="mt-2 text-lg font-semibold text-slate-900">{{ $jadwal->matakuliah->nama_matakuliah ?? $jadwal->kode_matakuliah }}</p>
            </div>
            <div>
                <p class="text-sm text-slate-500">Dosen</p>
                <p class="mt-2 text-lg font-semibold text-slate-900">{{ $jadwal->dosen->nama ?? $jadwal->nidn }}</p>
            </div>
            <div>
                <p class="text-sm text-slate-500">Kelas</p>
                <p class="mt-2 text-lg font-semibold text-slate-900">{{ $jadwal->kelas }}</p>
            </div>
            <div>
                <p class="text-sm text-slate-500">Hari / Jam</p>
                <p class="mt-2 text-lg font-semibold text-slate-900">{{ $jadwal->hari }} / {{ \Carbon\Carbon::parse($jadwal->jam)->format('H:i') }}</p>
            </div>
        </div>
        <div class="rounded-3xl bg-slate-50 p-6">
            <p class="text-sm text-slate-500">Tanggal Dibuat</p>
            <p class="mt-2 text-lg font-semibold text-slate-900">{{ $jadwal->created_at->format('d M Y') }}</p>
            <p class="mt-6 text-sm text-slate-500">Terakhir Diperbarui</p>
            <p class="mt-2 text-lg font-semibold text-slate-900">{{ $jadwal->updated_at->format('d M Y') }}</p>
        </div>
    </div>
    <div class="mt-6 flex justify-end">
        <a href="{{ route('jadwal.index') }}" class="rounded-2xl border border-slate-300 bg-slate-50 px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-100">Kembali</a>
    </div>
</div>
@endsection
