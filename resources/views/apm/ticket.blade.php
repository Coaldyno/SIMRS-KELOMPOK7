@extends('layouts.kiosk')

@section('title', 'Struk Antrean ' . $registration->queue_code)

@section('content')
    <div class="max-w-md mx-auto bg-white border-2 border-slate-800 rounded p-6 print-surface">
        <div class="text-center border-b-2 border-dashed border-slate-300 pb-4">
            <div class="text-xs font-bold uppercase tracking-widest text-slate-600">RSUD SEHAT SENTOSA</div>
            <div class="text-sm font-bold text-slate-900">BUKTI CHECK-IN ANJUNGAN MANDIRI (APM)</div>
            <div class="text-[11px] text-slate-500 code-data mt-0.5">{{ $registration->registration_number }} · {{ $registration->created_at->format('d/m/Y H:i') }} WIB</div>
        </div>

        <div class="py-5 text-center border-b-2 border-dashed border-slate-300">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Nomor Antrean Poliklinik</div>
            <div class="text-5xl font-bold text-slate-900 code-data tracking-tight my-2">{{ $registration->queue_code }}</div>
            <div class="text-sm font-bold text-teal-800">{{ $registration->polyclinic->name }}</div>
            <div class="text-xs text-slate-600 mt-0.5">{{ $registration->polyclinic->room_location }}</div>
        </div>

        <dl class="py-4 space-y-2 text-xs border-b-2 border-dashed border-slate-300">
            <div class="flex justify-between">
                <dt class="text-slate-500">Nama Pasien</dt>
                <dd class="font-bold text-slate-900">{{ $registration->patient->name }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-slate-500">Nomor Rekam Medis</dt>
                <dd class="font-semibold code-data text-slate-900">{{ $registration->patient->rm_number }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-slate-500">Dokter Pemeriksa</dt>
                <dd class="font-medium text-slate-800 text-right">{{ $registration->doctor->name }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-slate-500">Jenis Penjamin</dt>
                <dd class="font-bold uppercase text-slate-900">{{ $registration->payment_type === 'bpjs' ? 'BPJS KESEHATAN / JKN' : 'UMUM / MANDIRI' }}</dd>
            </div>
            @if($registration->sep_number)
                <div class="flex justify-between">
                    <dt class="text-slate-500">Nomor SEP Terbit</dt>
                    <dd class="font-semibold code-data text-teal-800">{{ $registration->sep_number }}</dd>
                </div>
            @endif
            <div class="flex justify-between">
                <dt class="text-slate-500">Status Kunjungan</dt>
                <dd class="font-semibold uppercase text-amber-800">{{ $registration->status }}</dd>
            </div>
        </dl>

        <div class="pt-3 text-center text-[11px] text-slate-600 leading-relaxed">
            Silakan menuju ruang tunggu <strong>{{ $registration->polyclinic->name }}</strong>. Petugas Perawat akan memanggil nomor antrean Anda untuk skrining tanda vital.
        </div>

        <div class="no-print mt-6 pt-4 border-t border-slate-200 flex items-center gap-3">
            <button onclick="window.print()" class="flex-1 py-2.5 px-4 rounded bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold tracking-wide cursor-pointer">
                CETAK STRUK ANTREAN
            </button>
            <a href="{{ route('apm.index') }}" class="py-2.5 px-4 rounded border border-slate-300 text-slate-700 hover:bg-slate-100 text-xs font-semibold">
                Selesai / Pasien Berikutnya
            </a>
        </div>
    </div>
@endsection
