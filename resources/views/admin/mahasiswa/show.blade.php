@extends('layouts.app')

@section('title', 'Detail Mahasiswa')
@section('header', 'Detail Mahasiswa')
@section('subheader', 'Informasi lengkap mahasiswa dan dosen wali.')

@section('content')
<div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
    <div class="grid gap-6 lg:grid-cols-2">
        <div class="space-y-4 rounded-3xl bg-slate-50 p-6">
            <div>
                <p class="text-sm text-slate-500">NPM</p>
                <p class="mt-2 text-lg font-semibold text-slate-900">{{ $mahasiswa->npm }}</p>
            </div>
            <div>
                <p class="text-sm text-slate-500">Nama</p>
                <p class="mt-2 text-lg font-semibold text-slate-900">{{ $mahasiswa->nama }}</p>
            </div>
            <div>
                <p class="text-sm text-slate-500">Dosen Wali</p>
                <p class="mt-2 text-lg font-semibold text-slate-900">{{ $mahasiswa->dosen->nama ?? 'Belum ditugaskan' }}</p>
            </div>
        </div>
        <div class="rounded-3xl bg-slate-50 p-6">
            <p class="text-sm text-slate-500">Tanggal Dibuat</p>
            <p class="mt-2 text-lg font-semibold text-slate-900">{{ $mahasiswa->created_at->format('d M Y') }}</p>
            <p class="mt-6 text-sm text-slate-500">Terakhir Diperbarui</p>
            <p class="mt-2 text-lg font-semibold text-slate-900">{{ $mahasiswa->updated_at->format('d M Y') }}</p>
        </div>
    </div>
    <div class="mt-6 flex justify-end">
        <a href="{{ route('mahasiswa.index') }}" class="rounded-2xl border border-slate-300 bg-slate-50 px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-100">Kembali</a>
    </div>
</div>
@endsection
