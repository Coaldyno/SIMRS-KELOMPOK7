@extends('layouts.app')

@section('title', 'Monitor Operasional IRJ')
@section('page_title', 'Monitor Operasional Instalasi Rawat Jalan')
@section('page_subtitle', 'Ringkasan alur pelayanan pasien harian lintas unit Loket, Poliklinik, Farmasi, dan Kasir')

@section('content')
    {{-- Metrik Operasional Harian --}}
    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-3 mb-6">
        <div class="bg-white border border-slate-200 rounded p-3.5">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Total Pasien RM</div>
            <div class="mt-1 text-2xl font-bold text-slate-900 code-data">{{ number_format($stats['total_patients']) }}</div>
            <div class="mt-0.5 text-[11px] text-slate-500">Terdaftar di Master</div>
        </div>
        <div class="bg-white border border-slate-200 rounded p-3.5">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Kunjungan Hari Ini</div>
            <div class="mt-1 text-2xl font-bold text-slate-900 code-data">{{ number_format($stats['today_visits']) }}</div>
            <div class="mt-0.5 text-[11px] text-slate-500">Loket & Kiosk APM</div>
        </div>
        <div class="bg-white border border-amber-200 rounded p-3.5">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-amber-800">Menunggu Poli</div>
            <div class="mt-1 text-2xl font-bold text-amber-800 code-data">{{ number_format($stats['waiting_poli']) }}</div>
            <div class="mt-0.5 text-[11px] text-amber-700">Status: menunggu</div>
        </div>
        <div class="bg-white border border-sky-200 rounded p-3.5">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-sky-800">Sedang Diperiksa</div>
            <div class="mt-1 text-2xl font-bold text-sky-800 code-data">{{ number_format($stats['in_progress_poli']) }}</div>
            <div class="mt-0.5 text-[11px] text-sky-700">TTV / Dokter Poli</div>
        </div>
        <div class="bg-white border border-teal-200 rounded p-3.5">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-teal-800">Antrean Farmasi</div>
            <div class="mt-1 text-2xl font-bold text-teal-800 code-data">{{ number_format($stats['waiting_pharmacy']) }}</div>
            <div class="mt-0.5 text-[11px] text-teal-700">E-Resep belum serah</div>
        </div>
        <div class="bg-white border border-slate-200 rounded p-3.5">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-600">Kasir / Klaim Aktif</div>
            <div class="mt-1 text-2xl font-bold text-slate-900 code-data">{{ number_format($stats['pending_billing']) }}</div>
            <div class="mt-0.5 text-[11px] text-emerald-700 font-medium">{{ $stats['completed_billing'] }} selesai pulang</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Kapasitas & Beban Antrean Poliklinik --}}
        <div class="lg:col-span-5 bg-white border border-slate-200 rounded overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-200 flex items-center justify-between bg-slate-50/60">
                <h2 class="text-sm font-semibold text-slate-800">Kepadatan Antrean per Poliklinik</h2>
                <span class="text-xs text-slate-500 code-data">{{ $today }}</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 text-[11px] font-semibold uppercase tracking-wider text-slate-500 bg-slate-50">
                            <th class="py-2.5 px-4">Poliklinik</th>
                            <th class="py-2.5 px-3 text-right">Total</th>
                            <th class="py-2.5 px-3 text-right">Tunggu</th>
                            <th class="py-2.5 px-4 text-right">Selesai</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @foreach($polyclinicSummary as $poli)
                            <tr class="hover:bg-slate-50/70">
                                <td class="py-2.5 px-4">
                                    <div class="font-medium text-slate-900">{{ $poli->name }}</div>
                                    <div class="text-[11px] text-slate-500 code-data">{{ $poli->code }} · Prefix {{ $poli->queue_prefix }}</div>
                                </td>
                                <td class="py-2.5 px-3 text-right font-semibold code-data">{{ $poli->today_count }}</td>
                                <td class="py-2.5 px-3 text-right code-data text-amber-700 font-medium">{{ $poli->waiting_count }}</td>
                                <td class="py-2.5 px-4 text-right code-data text-emerald-700 font-medium">{{ $poli->done_count }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pergerakan Pasien Hari Ini --}}
        <div class="lg:col-span-7 bg-white border border-slate-200 rounded overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-200 flex items-center justify-between bg-slate-50/60">
                <h2 class="text-sm font-semibold text-slate-800">Pelacakan Tahap Kunjungan Pasien Hari Ini</h2>
                <span class="text-xs text-slate-500">{{ $todayRegistrations->count() }} kunjungan</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 text-[11px] font-semibold uppercase tracking-wider text-slate-500 bg-slate-50">
                            <th class="py-2.5 px-4">Antrean</th>
                            <th class="py-2.5 px-3">Pasien & No. RM</th>
                            <th class="py-2.5 px-3">Poliklinik</th>
                            <th class="py-2.5 px-3">Penjamin</th>
                            <th class="py-2.5 px-4">Posisi Alur Saat Ini</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse($todayRegistrations as $reg)
                            <tr class="hover:bg-slate-50/70">
                                <td class="py-2.5 px-4 font-bold code-data text-slate-900">{{ $reg->queue_code }}</td>
                                <td class="py-2.5 px-3">
                                    <div class="font-medium text-slate-900">{{ $reg->patient->name }}</div>
                                    <div class="text-[11px] text-slate-500 code-data">{{ $reg->patient->rm_number }} · {{ strtoupper($reg->registration_channel) }}</div>
                                </td>
                                <td class="py-2.5 px-3">
                                    <div class="text-slate-800">{{ $reg->polyclinic->name }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $reg->doctor->name }}</div>
                                </td>
                                <td class="py-2.5 px-3">
                                    @if($reg->payment_type === 'bpjs')
                                        <span class="inline-block px-2 py-0.5 text-[11px] font-semibold rounded border bg-teal-50 text-teal-800 border-teal-200">BPJS / JKN</span>
                                    @else
                                        <span class="inline-block px-2 py-0.5 text-[11px] font-semibold rounded border bg-slate-100 text-slate-700 border-slate-300">UMUM</span>
                                    @endif
                                </td>
                                <td class="py-2.5 px-4">
                                    @php
                                        $badgeColor = match($reg->status) {
                                            'menunggu' => 'bg-amber-50 text-amber-800 border-amber-200',
                                            'diperiksa' => 'bg-sky-50 text-sky-800 border-sky-200',
                                            'selesai' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                            default => 'bg-slate-100 text-slate-600 border-slate-300',
                                        };
                                    @endphp
                                    <span class="inline-block px-2 py-0.5 text-[11px] font-medium rounded border {{ $badgeColor }}">
                                        {{ $reg->careStageLabel() }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-slate-500 text-xs">Belum ada registrasi kunjungan pada hari ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
