@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('header', 'Dashboard Admin')
@section('subheader', 'Ringkasan data sistem informasi akademik')

@section('content')
<div class="grid gap-6 xl:grid-cols-4 lg:grid-cols-2">
    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Total Dosen</p>
        <p class="mt-4 text-3xl font-semibold text-slate-900">{{ $stats['dosen'] }}</p>
    </div>
    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Total Mahasiswa</p>
        <p class="mt-4 text-3xl font-semibold text-slate-900">{{ $stats['mahasiswa'] }}</p>
    </div>
    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Total Mata Kuliah</p>
        <p class="mt-4 text-3xl font-semibold text-slate-900">{{ $stats['matakuliah'] }}</p>
    </div>
    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Total Jadwal</p>
        <p class="mt-4 text-3xl font-semibold text-slate-900">{{ $stats['jadwal'] }}</p>
    </div>
</div>
@endsection
