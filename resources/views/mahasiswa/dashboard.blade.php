@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa')
@section('header', 'Dashboard Mahasiswa')
@section('subheader', 'Lihat KRS dan jadwal perkuliahan Anda')

@section('content')
<div class="space-y-6">
    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-xl font-semibold text-slate-900">Halo, {{ $mahasiswa->nama }}</h2>
        <p class="mt-2 text-slate-600">NPM: {{ $mahasiswa->npm }}</p>
        <p class="mt-2 text-slate-600">Dosen Wali: {{ $mahasiswa->dosen->nama ?? 'Belum ditugaskan' }}</p>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-slate-900">KRS Anda</h3>
            <div class="mt-4 space-y-3">
                @forelse($krs as $matakuliah)
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-sm text-slate-500">{{ $matakuliah->kode_matakuliah }}</p>
                        <p class="text-base font-semibold text-slate-900">{{ $matakuliah->nama_matakuliah }}</p>
                        <p class="text-sm text-slate-600">SKS: {{ $matakuliah->sks }}</p>
                    </div>
                @empty
                    <p class="text-slate-600">Belum ada mata kuliah dalam KRS Anda.</p>
                @endforelse
            </div>
        </div>

        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-slate-900">Jadwal Perkuliahan</h3>
            <div class="mt-4 space-y-3">
                @forelse($jadwal as $item)
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-sm text-slate-500">{{ $item->hari }}, {{ \Carbon\Carbon::parse($item->jam)->format('H:i') }}</p>
                        <p class="text-base font-semibold text-slate-900">{{ $item->matakuliah->nama_matakuliah ?? $item->kode_matakuliah }}</p>
                        <p class="text-sm text-slate-600">Dosen: {{ $item->dosen->nama ?? '-' }} • Kelas {{ $item->kelas }}</p>
                    </div>
                @empty
                    <p class="text-slate-600">Tidak ada jadwal tersedia.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
