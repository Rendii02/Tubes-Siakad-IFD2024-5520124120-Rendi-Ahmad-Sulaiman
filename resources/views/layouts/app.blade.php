<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'SIAKAD') }} - @yield('title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
    <div class="flex min-h-screen">
        <aside class="w-72 bg-slate-800 text-slate-100">
            <div class="p-6 space-y-4">
                <a href="{{ route('dashboard') }}" class="block text-2xl font-semibold text-white">SIAKAD</a>
                <p class="text-sm text-slate-300">Sistem Informasi Akademik</p>
            </div>
            <nav class="px-4 pb-6 space-y-1">
                <x-nav-link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')">Dashboard</x-nav-link>

                @if(auth()->user()->isAdmin())
                    <x-nav-link href="{{ route('dosen.index') }}" :active="request()->routeIs('dosen.*')">Dosen</x-nav-link>
                    <x-nav-link href="{{ route('mahasiswa.index') }}" :active="request()->routeIs('mahasiswa.*')">Mahasiswa</x-nav-link>
                    <x-nav-link href="{{ route('matakuliah.index') }}" :active="request()->routeIs('matakuliah.*')">Mata Kuliah</x-nav-link>
                    <x-nav-link href="{{ route('jadwal.index') }}" :active="request()->routeIs('jadwal.*')">Jadwal</x-nav-link>
                @else
                    <x-nav-link href="{{ route('krs.index') }}" :active="request()->routeIs('krs.*')">KRS Saya</x-nav-link>
                @endif
            </nav>
        </aside>

        <div class="flex-1 flex flex-col">
            <header class="bg-white border-b border-slate-200">
                <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">
                    <div>
                        <h1 class="text-xl font-semibold text-slate-900">@yield('header')</h1>
                        <p class="text-sm text-slate-500">@yield('subheader')</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-sm text-slate-700">{{ auth()->user()->name }} • {{ auth()->user()->role }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="rounded bg-slate-800 px-4 py-2 text-sm text-white hover:bg-slate-900">Logout</button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-auto p-6">
                @if(session('success'))
                    <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-rose-800">{{ session('error') }}</div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
