<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Sistem — SIMRS RSUD Sehat Sentosa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-slate-100 text-slate-900 flex flex-col justify-center py-10 px-4">
    <div class="max-w-4xl w-full mx-auto grid grid-cols-1 lg:grid-cols-12 bg-white border border-slate-300 rounded-md overflow-hidden shadow-xs">
        {{-- Panel Kiri: Informasi Unit Kerja --}}
        <div class="lg:col-span-5 bg-slate-900 text-slate-200 p-7 flex flex-col justify-between border-b lg:border-b-0 lg:border-r border-slate-800">
            <div>
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-9 h-9 rounded bg-teal-600 text-white flex items-center justify-center font-bold text-lg">+</div>
                    <div>
                        <div class="text-[11px] font-semibold uppercase tracking-widest text-teal-400">Sistem Informasi Rumah Sakit</div>
                        <div class="text-base font-bold text-white">RSUD SEHAT SENTOSA</div>
                    </div>
                </div>
                <h2 class="text-lg font-semibold text-white leading-snug">Modul Terpadu Instalasi Rawat Jalan (IRJ)</h2>
                <p class="mt-2 text-xs text-slate-400 leading-relaxed">
                    Sistem operasional pelayanan rawat jalan dari pendaftaran loket & APM, pemeriksaan klinis SOAP & ICD-10, telaah E-Resep farmasi, hingga penyelesaian kasir dan verifikasi klaim JKN.
                </p>

                <div class="mt-6 pt-5 border-t border-slate-800">
                    <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-2.5">Akun Staf Unit Kerja (Klik untuk isi cepat)</div>
                    <div class="space-y-1.5">
                        @foreach($demoAccounts as $acc)
                            <button
                                type="button"
                                onclick="fillLogin('{{ $acc->username }}')"
                                class="w-full text-left px-3 py-2 rounded bg-slate-800/80 hover:bg-slate-800 border border-slate-700/80 flex items-center justify-between text-xs transition-colors cursor-pointer"
                            >
                                <span class="font-medium text-slate-200 truncate pr-2">{{ $acc->name }}</span>
                                <span class="code-data text-[11px] px-1.5 py-0.5 rounded bg-slate-900 text-teal-300 shrink-0">{{ $acc->username }}</span>
                            </button>
                        @endforeach
                    </div>
                    <p class="mt-2 text-[11px] text-slate-500">Kata sandi standar seluruh akun demo: <span class="code-data text-slate-300">password</span></p>
                </div>
            </div>

            @if(\Illuminate\Support\Facades\Route::has('apm.index'))
                <div class="mt-6 pt-4 border-t border-slate-800">
                    <a href="{{ route('apm.index') }}" class="block w-full text-center px-3 py-2.5 rounded bg-teal-700 hover:bg-teal-600 text-white text-xs font-semibold tracking-wide transition-colors">
                        Buka Layar Kiosk Anjungan Mandiri (APM) &rarr;
                    </a>
                </div>
            @endif
        </div>

        {{-- Panel Kanan: Form Otentikasi --}}
        <div class="lg:col-span-7 p-8 flex flex-col justify-center">
            <div class="max-w-sm w-full mx-auto">
                <div class="text-xs font-semibold uppercase tracking-wider text-teal-700">Otentikasi Petugas</div>
                <h1 class="text-xl font-bold text-slate-900 mt-1">Masuk ke Ruang Kerja SIMRS</h1>
                <p class="text-xs text-slate-500 mt-1">Masukkan username atau email petugas sesuai penugasan unit.</p>

                @if($errors->any())
                    <div class="mt-4 px-3.5 py-2.5 rounded border border-rose-300 bg-rose-50 text-rose-800 text-xs font-medium">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.submit') }}" class="mt-6 space-y-4">
                    @csrf
                    <div>
                        <label for="login" class="block text-xs font-semibold text-slate-700 mb-1">Username / Email Petugas</label>
                        <input
                            type="text"
                            id="login"
                            name="login"
                            value="{{ old('login') }}"
                            required
                            autofocus
                            placeholder="Contoh: kasir, loket, perawat, dokter, farmasi, admin"
                            class="w-full px-3 py-2 text-sm border border-slate-300 rounded focus:outline-none focus:border-teal-700 focus:ring-1 focus:ring-teal-700"
                        >
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold text-slate-700 mb-1">Kata Sandi</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            placeholder="••••••••"
                            class="w-full px-3 py-2 text-sm border border-slate-300 rounded focus:outline-none focus:border-teal-700 focus:ring-1 focus:ring-teal-700"
                        >
                    </div>

                    <div class="flex items-center justify-between pt-1">
                        <label class="inline-flex items-center gap-2 text-xs text-slate-600">
                            <input type="checkbox" name="remember" class="rounded border-slate-300 text-teal-700 focus:ring-teal-700">
                            <span>Ingat sesi perangkat unit ini</span>
                        </label>
                    </div>

                    <button
                        type="submit"
                        class="w-full py-2.5 px-4 rounded bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold transition-colors cursor-pointer"
                    >
                        Masuk Sistem
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function fillLogin(username) {
            document.getElementById('login').value = username;
            document.getElementById('password').value = 'password';
            document.getElementById('login').focus();
        }
    </script>
</body>
</html>
