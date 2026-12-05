<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIMRS Rawat Jalan') — RSUD Sehat Sentosa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-slate-50 text-slate-900">
    <div class="min-h-full flex">
        {{-- Sidebar Operasional Staf --}}
        <aside class="no-print w-64 shrink-0 bg-slate-900 text-slate-300 flex flex-col border-r border-slate-800">
            <div class="h-15 px-4 flex items-center gap-3 border-b border-slate-800 bg-slate-950/50">
                <div class="w-8 h-8 rounded bg-teal-700 text-white flex items-center justify-center font-bold text-sm tracking-tight shrink-0">
                    +
                </div>
                <div class="min-w-0">
                    <div class="text-xs font-semibold tracking-wider uppercase text-teal-400">SIMRS IRJ</div>
                    <div class="text-sm font-semibold text-white truncate">RSUD Sehat Sentosa</div>
                </div>
            </div>

            @php
                $user = auth()->user();
                $navClass = fn (bool $active) => $active
                    ? 'flex items-center justify-between px-3 py-2 text-sm font-medium rounded bg-teal-800/40 text-white border-l-2 border-teal-400'
                    : 'flex items-center justify-between px-3 py-2 text-sm font-medium rounded text-slate-300 hover:bg-slate-800/70 hover:text-white transition-colors';
            @endphp

            <nav class="flex-1 px-3 py-4 space-y-5 overflow-y-auto">
                <div>
                    <div class="px-3 mb-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Ikhtisar Unit</div>
                    <div class="space-y-1">
                        <a href="{{ route('dashboard') }}" class="{{ $navClass(request()->routeIs('dashboard')) }}">
                            <span>Monitor Harian IRJ</span>
                        </a>
                        @if(\Illuminate\Support\Facades\Route::has('apm.index'))
                            <a href="{{ route('apm.index') }}" target="_blank" class="flex items-center justify-between px-3 py-2 text-sm font-medium rounded text-slate-400 hover:bg-slate-800/70 hover:text-white transition-colors">
                                <span>Layar Kiosk APM</span>
                                <span class="text-[10px] font-mono px-1.5 py-0.5 rounded bg-slate-800 text-slate-300">PUBLIK</span>
                            </a>
                        @endif
                    </div>
                </div>

                @if($user && $user->hasRole('loket'))
                    <div>
                        <div class="px-3 mb-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Tahap 1 · Loket & Pasien</div>
                        <div class="space-y-1">
                            @if(\Illuminate\Support\Facades\Route::has('registrations.index'))
                                <a href="{{ route('registrations.index') }}" class="{{ $navClass(request()->routeIs('registrations.*')) }}">
                                    <span>Registrasi & Antrean</span>
                                </a>
                            @endif
                            @if(\Illuminate\Support\Facades\Route::has('patients.index'))
                                <a href="{{ route('patients.index') }}" class="{{ $navClass(request()->routeIs('patients.*')) }}">
                                    <span>Data Master Pasien</span>
                                </a>
                            @endif
                        </div>
                    </div>
                @endif

                @if($user && $user->hasRole('perawat', 'dokter'))
                    <div>
                        <div class="px-3 mb-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Tahap 2 · Poliklinik EMR</div>
                        <div class="space-y-1">
                            @if(\Illuminate\Support\Facades\Route::has('emr.index'))
                                <a href="{{ route('emr.index') }}" class="{{ $navClass(request()->routeIs('emr.*')) }}">
                                    <span>Antrean & Pemeriksaan</span>
                                </a>
                            @endif
                        </div>
                    </div>
                @endif

                @if($user && $user->hasRole('farmasi'))
                    <div>
                        <div class="px-3 mb-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Tahap 3 · Depo Farmasi</div>
                        <div class="space-y-1">
                            @if(\Illuminate\Support\Facades\Route::has('pharmacy.index'))
                                <a href="{{ route('pharmacy.index') }}" class="{{ $navClass(request()->routeIs('pharmacy.*')) }}">
                                    <span>Antrean E-Resep Rajal</span>
                                </a>
                            @endif
                        </div>
                    </div>
                @endif

                @if($user && $user->hasRole('kasir'))
                    <div>
                        <div class="px-3 mb-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Tahap 4 · Kasir & Klaim</div>
                        <div class="space-y-1">
                            @if(\Illuminate\Support\Facades\Route::has('billing.index'))
                                <a href="{{ route('billing.index') }}" class="{{ $navClass(request()->routeIs('billing.index') || request()->routeIs('billing.show')) }}">
                                    <span>Tagihan & Klaim JKN</span>
                                </a>
                            @endif
                            @if(\Illuminate\Support\Facades\Route::has('billing.reports'))
                                <a href="{{ route('billing.reports') }}" class="{{ $navClass(request()->routeIs('billing.reports')) }}">
                                    <span>Laporan Kunjungan IRJ</span>
                                </a>
                            @endif
                        </div>
                    </div>
                @endif

                @if($user && $user->hasRole('admin'))
                    <div>
                        <div class="px-3 mb-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">Master Data RS</div>
                        <div class="space-y-1">
                            @if(\Illuminate\Support\Facades\Route::has('master.polyclinics.index'))
                                <a href="{{ route('master.polyclinics.index') }}" class="{{ $navClass(request()->routeIs('master.polyclinics.*')) }}">
                                    <span>Master Poliklinik</span>
                                </a>
                                <a href="{{ route('master.doctors.index') }}" class="{{ $navClass(request()->routeIs('master.doctors.*')) }}">
                                    <span>Master Dokter</span>
                                </a>
                                <a href="{{ route('master.medicines.index') }}" class="{{ $navClass(request()->routeIs('master.medicines.*')) }}">
                                    <span>Master Obat & Stok</span>
                                </a>
                            @endif
                        </div>
                    </div>
                @endif
            </nav>

            @if($user)
                <div class="p-3 border-t border-slate-800 bg-slate-950/60">
                    <div class="text-xs font-semibold text-white truncate">{{ $user->name }}</div>
                    <div class="text-[11px] text-slate-400 truncate mt-0.5">{{ $user->roleLabel() }}</div>
                    <form method="POST" action="{{ route('logout') }}" class="mt-2.5">
                        @csrf
                        <button type="submit" class="w-full text-left px-2.5 py-1.5 text-xs font-medium rounded border border-slate-700 text-slate-300 hover:bg-slate-800 hover:text-white transition-colors cursor-pointer">
                            Keluar Sesi Kerja
                        </button>
                    </form>
                </div>
            @endif
        </aside>

        {{-- Area Konten Utama --}}
        <div class="flex-1 flex flex-col min-w-0">
            <header class="no-print h-15 bg-white border-b border-slate-200 px-6 flex items-center justify-between">
                <div>
                    <h1 class="text-base font-semibold text-slate-900">@yield('page_title', 'Instalasi Rawat Jalan')</h1>
                    @hasSection('page_subtitle')
                        <p class="text-xs text-slate-500">@yield('page_subtitle')</p>
                    @endif
                </div>
                <div class="flex items-center gap-4">
                    <div class="text-right hidden sm:block">
                        <div class="text-xs font-medium text-slate-700 code-data">{{ now()->translatedFormat('d M Y · H:i') }} WIB</div>
                        <div class="text-[11px] text-slate-500">Instalasi Rawat Jalan (IRJ)</div>
                    </div>
                    @yield('header_actions')
                </div>
            </header>

            <main class="flex-1 p-6 print-surface">
                @if(session('success'))
                    <div class="no-print mb-4 px-4 py-3 rounded border border-emerald-300 bg-emerald-50 text-emerald-900 text-sm flex items-center justify-between">
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="no-print mb-4 px-4 py-3 rounded border border-rose-300 bg-rose-50 text-rose-900 text-sm">
                        {{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="no-print mb-4 px-4 py-3 rounded border border-rose-300 bg-rose-50 text-rose-900 text-sm">
                        <div class="font-semibold mb-1">Periksa kembali data isian berikut:</div>
                        <ul class="list-disc list-inside text-xs space-y-0.5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
