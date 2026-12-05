<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Anjungan Pendaftaran Mandiri (APM)') — RSUD Sehat Sentosa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600;700&family=IBM+Plex+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-slate-100 text-slate-900 flex flex-col">
    <header class="no-print bg-slate-900 text-white border-b-4 border-teal-600 px-6 py-4">
        <div class="max-w-5xl mx-auto flex items-center justify-between">
            <div class="flex items-center gap-3.5">
                <div class="w-10 h-10 rounded bg-teal-600 text-white flex items-center justify-center font-bold text-xl">+</div>
                <div>
                    <div class="text-xs font-semibold uppercase tracking-widest text-teal-400">Anjungan Pendaftaran Mandiri (APM)</div>
                    <div class="text-lg font-bold tracking-tight">RSUD SEHAT SENTOSA — INSTALASI RAWAT JALAN</div>
                </div>
            </div>
            <div class="flex items-center gap-4">
                <div class="text-right hidden sm:block">
                    <div class="text-sm font-semibold code-data">{{ now()->format('d/m/Y · H:i') }} WIB</div>
                    <div class="text-xs text-slate-400">Layanan Mandiri Pasien Terdaftar</div>
                </div>
                <a href="{{ route('login') }}" class="px-3 py-1.5 text-xs font-medium rounded border border-slate-700 text-slate-300 hover:bg-slate-800">
                    Portal Petugas
                </a>
            </div>
        </div>
    </header>

    <main class="flex-1 max-w-5xl w-full mx-auto px-6 py-8 print-surface">
        @if(session('error'))
            <div class="no-print mb-6 px-4 py-3.5 rounded border-l-4 border-rose-600 bg-white shadow-xs text-rose-900 text-sm font-medium">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="no-print mb-6 px-4 py-3.5 rounded border-l-4 border-rose-600 bg-white shadow-xs text-rose-900 text-sm">
                <div class="font-semibold mb-1">Data belum lengkap:</div>
                <ul class="list-disc list-inside text-xs space-y-0.5">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="no-print border-t border-slate-200 bg-white py-3 px-6 text-center text-xs text-slate-500">
        Pasien Baru yang belum memiliki Nomor Rekam Medis (No. RM) silakan menuju <strong>Loket Pendaftaran Lt. 1 IRJ</strong> dengan membawa KTP/KK.
    </footer>
    @stack('scripts')
</body>
</html>
