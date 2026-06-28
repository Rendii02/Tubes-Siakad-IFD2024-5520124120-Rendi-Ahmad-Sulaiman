@extends('layouts.app')

@section('title', 'Data Mahasiswa')
@section('header', 'Data Mahasiswa')
@section('subheader', 'Kelola data mahasiswa, wali dosen, dan informasi akademik.')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:flex-row sm:items-center sm:justify-between">
        <form class="flex w-full items-center gap-3" method="GET" action="{{ route('mahasiswa.index') }}">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari NPM atau nama mahasiswa"
                class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-slate-500 focus:outline-none"
            >
            <button class="rounded-2xl bg-slate-800 px-5 py-3 text-sm font-semibold text-white hover:bg-slate-900">Cari</button>
        </form>
        <a href="{{ route('mahasiswa.create') }}" class="inline-flex items-center rounded-2xl bg-cyan-600 px-5 py-3 text-sm font-semibold text-white hover:bg-cyan-700">Tambah Mahasiswa</a>
    </div>

    <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-sm text-slate-700">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-4 text-left font-semibold uppercase tracking-wider">NPM</th>
                    <th class="px-6 py-4 text-left font-semibold uppercase tracking-wider">Nama</th>
                    <th class="px-6 py-4 text-left font-semibold uppercase tracking-wider">Dosen Wali</th>
                    <th class="px-6 py-4 text-left font-semibold uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 bg-white">
                @forelse($mahasiswas as $mahasiswa)
                    <tr>
                        <td class="px-6 py-4">{{ $mahasiswa->npm }}</td>
                        <td class="px-6 py-4">{{ $mahasiswa->nama }}</td>
                        <td class="px-6 py-4">{{ $mahasiswa->dosen->nama ?? 'Belum ada' }}</td>
                        <td class="px-6 py-4 space-x-2">
                            <a href="{{ route('mahasiswa.show', $mahasiswa) }}" class="rounded-full border border-slate-300 bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-200">Lihat</a>
                            <a href="{{ route('mahasiswa.edit', $mahasiswa) }}" class="rounded-full border border-slate-300 bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-200">Edit</a>
                            <form action="{{ route('mahasiswa.destroy', $mahasiswa) }}" method="POST" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-full border border-rose-300 bg-rose-50 px-3 py-1 text-xs font-semibold text-rose-700 hover:bg-rose-100">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-slate-500">Tidak ada data mahasiswa.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="rounded-3xl border border-slate-200 bg-white p-6 text-right shadow-sm">
        {{ $mahasiswas->links() }}
    </div>
</div>
@endsection
