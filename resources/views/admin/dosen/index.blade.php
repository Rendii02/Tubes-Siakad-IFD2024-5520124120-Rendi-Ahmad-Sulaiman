@extends('layouts.app')

@section('title', 'Data Dosen')
@section('header', 'Data Dosen')
@section('subheader', 'Kelola data dosen dan supervisi akademik.')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:flex-row sm:items-center sm:justify-between">
        <form class="flex w-full items-center gap-3" method="GET" action="{{ route('dosen.index') }}">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari NIDN atau nama dosen"
                class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-800 focus:border-slate-500 focus:outline-none"
            >
            <button class="rounded-2xl bg-slate-800 px-5 py-3 text-sm font-semibold text-white hover:bg-slate-900">Cari</button>
        </form>
        <a href="{{ route('dosen.create') }}" class="inline-flex items-center rounded-2xl bg-cyan-600 px-5 py-3 text-sm font-semibold text-white hover:bg-cyan-700">Tambah Dosen</a>
    </div>

    <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-sm text-slate-700">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-4 text-left font-semibold uppercase tracking-wider">NIDN</th>
                    <th class="px-6 py-4 text-left font-semibold uppercase tracking-wider">Nama</th>
                    <th class="px-6 py-4 text-left font-semibold uppercase tracking-wider">Dibuat</th>
                    <th class="px-6 py-4 text-left font-semibold uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 bg-white">
                @forelse($dosens as $dosen)
                    <tr>
                        <td class="px-6 py-4">{{ $dosen->nidn }}</td>
                        <td class="px-6 py-4">{{ $dosen->nama }}</td>
                        <td class="px-6 py-4">{{ $dosen->created_at->format('d M Y') }}</td>
                        <td class="px-6 py-4 space-x-2">
                            <a href="{{ route('dosen.edit', $dosen) }}" class="rounded-full border border-slate-300 bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-200">Edit</a>
                            <form action="{{ route('dosen.destroy', $dosen) }}" method="POST" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-full border border-rose-300 bg-rose-50 px-3 py-1 text-xs font-semibold text-rose-700 hover:bg-rose-100">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-slate-500">Tidak ada data dosen.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="rounded-3xl border border-slate-200 bg-white p-6 text-right shadow-sm">
        {{ $dosens->links() }}
    </div>
</div>
@endsection
