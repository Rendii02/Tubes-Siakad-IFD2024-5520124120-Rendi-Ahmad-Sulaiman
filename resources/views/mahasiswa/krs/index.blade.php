@extends('layouts.app')

@section('title', 'KRS Saya')
@section('header', 'KRS Saya')
@section('subheader', 'Ambil atau batalkan mata kuliah sesuai KRS Anda.')

@section('content')
<div class="space-y-6">
    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-slate-900">Tambah Mata Kuliah</h2>
        <form action="{{ route('krs.store') }}" method="POST" class="mt-4 flex flex-col gap-4 sm:flex-row sm:items-center">
            @csrf
            <select name="kode_matakuliah" class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-slate-500 focus:outline-none">
                <option value="">Pilih mata kuliah</option>
                @foreach($matakuliahs as $matakuliah)
                    <option value="{{ $matakuliah->kode_matakuliah }}">{{ $matakuliah->nama_matakuliah }} ({{ $matakuliah->kode_matakuliah }})</option>
                @endforeach
            </select>
            <button type="submit" class="rounded-2xl bg-slate-800 px-5 py-3 text-sm font-semibold text-white hover:bg-slate-900">Tambahkan</button>
        </form>
        @error('kode_matakuliah')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
    </div>

    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-slate-900">Mata Kuliah dalam KRS</h2>
        <div class="mt-4 space-y-4">
            @forelse($krs as $item)
                <div class="flex flex-col gap-3 rounded-3xl border border-slate-200 bg-slate-50 p-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm text-slate-500">{{ $item->matakuliah->kode_matakuliah ?? '-' }}</p>
                        <p class="text-base font-semibold text-slate-900">{{ $item->matakuliah->nama_matakuliah ?? 'Mata kuliah tidak ditemukan' }}</p>
                        <p class="text-sm text-slate-600">SKS: {{ $item->matakuliah->sks ?? '-' }}</p>
                    </div>
                    <form action="{{ route('krs.destroy', $item) }}" method="POST" class="text-right">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-2xl border border-rose-300 bg-rose-50 px-4 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-100">Batalkan</button>
                    </form>
                </div>
            @empty
                <p class="text-slate-600">Belum ada mata kuliah dalam KRS Anda.</p>
            @endforelse
        </div>
        <div class="mt-6 flex items-center justify-end gap-3">
            <a href="{{ route('krs.exportPdf') }}" target="_blank" class="inline-flex items-center rounded-2xl bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-900">Export PDF</a>
            <div>
                {{ $krs->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
