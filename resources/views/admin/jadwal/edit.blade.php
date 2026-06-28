@extends('layouts.app')

@section('title', 'Edit Jadwal')
@section('header', 'Edit Jadwal')
@section('subheader', 'Perbarui jadwal perkuliahan.')

@section('content')
<div class="max-w-3xl rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
    <form action="{{ route('jadwal.update', $jadwal) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium text-slate-700">Mata Kuliah</label>
            <select name="kode_matakuliah" class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-slate-500 focus:outline-none">
                <option value="">Pilih mata kuliah</option>
                @foreach(App\Models\Matakuliah::all() as $matakuliah)
                    <option value="{{ $matakuliah->kode_matakuliah }}" {{ old('kode_matakuliah', $jadwal->kode_matakuliah) == $matakuliah->kode_matakuliah ? 'selected' : '' }}>{{ $matakuliah->nama_matakuliah }} ({{ $matakuliah->kode_matakuliah }})</option>
                @endforeach
            </select>
            @error('kode_matakuliah')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700">Dosen</label>
            <select name="nidn" class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-slate-500 focus:outline-none">
                <option value="">Pilih dosen</option>
                @foreach(App\Models\Dosen::all() as $dosen)
                    <option value="{{ $dosen->nidn }}" {{ old('nidn', $jadwal->nidn) == $dosen->nidn ? 'selected' : '' }}>{{ $dosen->nama }} ({{ $dosen->nidn }})</option>
                @endforeach
            </select>
            @error('nidn')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
        </div>

        <div class="grid gap-6 sm:grid-cols-2">
            <div>
                <label class="block text-sm font-medium text-slate-700">Kelas</label>
                <input type="text" name="kelas" value="{{ old('kelas', $jadwal->kelas) }}" class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-slate-500 focus:outline-none" placeholder="A">
                @error('kelas')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Hari</label>
                <select name="hari" class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-slate-500 focus:outline-none">
                    <option value="">Pilih hari</option>
                    @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $hari)
                        <option value="{{ $hari }}" {{ old('hari', $jadwal->hari) == $hari ? 'selected' : '' }}>{{ $hari }}</option>
                    @endforeach
                </select>
                @error('hari')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700">Jam</label>
            <input type="time" name="jam" value="{{ old('jam', \Carbon\Carbon::parse($jadwal->jam)->format('H:i')) }}" class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-slate-500 focus:outline-none">
            @error('jam')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
        </div>

        <div class="flex items-center gap-3 pt-4">
            <a href="{{ route('jadwal.index') }}" class="rounded-2xl border border-slate-300 bg-slate-50 px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-100">Kembali</a>
            <button type="submit" class="rounded-2xl bg-slate-800 px-5 py-3 text-sm font-semibold text-white hover:bg-slate-900">Perbarui</button>
        </div>
    </form>
</div>
@endsection
