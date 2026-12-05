@extends('layouts.app')

@section('title', 'Antrean & Registrasi Kunjungan')
@section('page_title', 'Daftar Antrean Kunjungan Rawat Jalan')
@section('page_subtitle', 'Loket Pendaftaran IRJ — Monitor antrean poliklinik harian, validasi SEP BPJS, dan cetak bukti registrasi')

@section('header_actions')
    <div class="flex gap-2">
        <a href="{{ route('patients.create') }}" class="px-3 py-2 rounded border border-slate-300 text-slate-700 hover:bg-slate-100 text-xs font-semibold">
            + Pasien Baru
        </a>
        <a href="{{ route('registrations.create') }}" class="px-3.5 py-2 rounded bg-teal-700 hover:bg-teal-800 text-white text-xs font-semibold">
            + Registrasi Kunjungan Poli
        </a>
    </div>
@endsection

@section('content')
    {{-- Ringkasan Status Antrean --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-5">
        <div class="bg-white border border-slate-200 rounded p-3">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Total Antrean</div>
            <div class="text-xl font-bold code-data text-slate-900 mt-0.5">{{ $counters['total'] }}</div>
        </div>
        <div class="bg-white border border-amber-200 rounded p-3">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-amber-800">Menunggu Poli</div>
            <div class="text-xl font-bold code-data text-amber-800 mt-0.5">{{ $counters['menunggu'] }}</div>
        </div>
        <div class="bg-white border border-sky-200 rounded p-3">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-sky-800">Sedang Diperiksa</div>
            <div class="text-xl font-bold code-data text-sky-800 mt-0.5">{{ $counters['diperiksa'] }}</div>
        </div>
        <div class="bg-white border border-emerald-200 rounded p-3">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-emerald-800">Selesai Poli</div>
            <div class="text-xl font-bold code-data text-emerald-800 mt-0.5">{{ $counters['selesai'] }}</div>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="bg-white border border-slate-200 rounded p-4 mb-5">
        <form method="GET" action="{{ route('registrations.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
            <div>
                <label class="block text-[11px] font-semibold uppercase text-slate-600 mb-1">Tanggal Kunjungan</label>
                <input type="date" name="date" value="{{ $date }}" class="w-full px-3 py-1.5 text-xs code-data border border-slate-300 rounded">
            </div>
            <div>
                <label class="block text-[11px] font-semibold uppercase text-slate-600 mb-1">Poliklinik</label>
                <select name="polyclinic_id" class="w-full px-3 py-1.5 text-xs border border-slate-300 rounded bg-white">
                    <option value="">Semua Poliklinik</option>
                    @foreach($polyclinics as $poli)
                        <option value="{{ $poli->id }}" @selected((string) $polyclinicId === (string) $poli->id)>{{ $poli->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-semibold uppercase text-slate-600 mb-1">Status Kunjungan</label>
                <select name="status" class="w-full px-3 py-1.5 text-xs border border-slate-300 rounded bg-white">
                    <option value="">Semua Status</option>
                    <option value="menunggu" @selected($status === 'menunggu')>Menunggu</option>
                    <option value="diperiksa" @selected($status === 'diperiksa')>Diperiksa</option>
                    <option value="selesai" @selected($status === 'selesai')>Selesai</option>
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-semibold uppercase text-slate-600 mb-1">Penjamin</label>
                <select name="payment_type" class="w-full px-3 py-1.5 text-xs border border-slate-300 rounded bg-white">
                    <option value="">Semua Penjamin</option>
                    <option value="umum" @selected($paymentType === 'umum')>Umum / Mandiri</option>
                    <option value="bpjs" @selected($paymentType === 'bpjs')>BPJS / JKN</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 py-1.5 px-3 rounded bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold cursor-pointer">
                    Terapkan
                </button>
                <a href="{{ route('registrations.index') }}" class="py-1.5 px-3 rounded border border-slate-300 text-slate-700 hover:bg-slate-100 text-xs font-medium">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- Tabel Antrean --}}
    <div class="bg-white border border-slate-200 rounded overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 text-[11px] font-semibold uppercase tracking-wider text-slate-500 bg-slate-50">
                        <th class="py-2.5 px-4">No. Antrean</th>
                        <th class="py-2.5 px-3">Pasien & No. RM</th>
                        <th class="py-2.5 px-3">Poliklinik & Dokter</th>
                        <th class="py-2.5 px-3">Penjamin & SEP/Rujukan</th>
                        <th class="py-2.5 px-3">Status Poli</th>
                        <th class="py-2.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($registrations as $reg)
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-2.5 px-4 whitespace-nowrap">
                                <div class="text-sm font-bold code-data text-slate-900">{{ $reg->queue_code }}</div>
                                <div class="text-[10px] font-semibold uppercase text-slate-500">{{ $reg->registration_channel }}</div>
                            </td>
                            <td class="py-2.5 px-3">
                                <div class="font-semibold text-slate-900">{{ $reg->patient->name }}</div>
                                <div class="text-[11px] text-slate-500 code-data">{{ $reg->patient->rm_number }} · {{ $reg->registration_number }}</div>
                            </td>
                            <td class="py-2.5 px-3">
                                <div class="font-medium text-slate-900">{{ $reg->polyclinic->name }}</div>
                                <div class="text-[11px] text-slate-500">{{ $reg->doctor->name }}</div>
                            </td>
                            <td class="py-2.5 px-3">
                                @if($reg->payment_type === 'bpjs')
                                    <span class="inline-block px-2 py-0.5 text-[10px] font-semibold rounded border bg-teal-50 text-teal-800 border-teal-200">BPJS / JKN</span>
                                    <div class="text-[11px] code-data text-slate-600 mt-0.5">SEP: {{ $reg->sep_number ?: '-' }}</div>
                                @else
                                    <span class="inline-block px-2 py-0.5 text-[10px] font-semibold rounded border bg-slate-100 text-slate-700 border-slate-300">UMUM</span>
                                    <div class="text-[11px] text-slate-500 mt-0.5">{{ $reg->guarantor_notes }}</div>
                                @endif
                            </td>
                            <td class="py-2.5 px-3 whitespace-nowrap">
                                @php
                                    $stBadge = match($reg->status) {
                                        'menunggu' => 'bg-amber-50 text-amber-800 border-amber-200',
                                        'diperiksa' => 'bg-sky-50 text-sky-800 border-sky-200',
                                        'selesai' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                        default => 'bg-rose-50 text-rose-800 border-rose-200',
                                    };
                                @endphp
                                <span class="inline-block px-2 py-0.5 text-[11px] font-semibold uppercase rounded border {{ $stBadge }}">
                                    {{ $reg->status }}
                                </span>
                                <div class="text-[11px] text-slate-500 mt-0.5">{{ $reg->careStageLabel() }}</div>
                            </td>
                            <td class="py-2.5 px-4 text-right whitespace-nowrap space-x-1">
                                <a href="{{ route('registrations.print', $reg) }}" target="_blank" class="inline-block px-2.5 py-1 rounded border border-slate-300 text-slate-700 hover:bg-slate-100 font-medium">
                                    Cetak Bukti/SEP
                                </a>
                                @if($reg->status === 'menunggu')
                                    <form method="POST" action="{{ route('registrations.cancel', $reg) }}" class="inline-block" onsubmit="return confirm('Batalkan antrean kunjungan ini?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-2 py-1 rounded border border-rose-200 text-rose-700 hover:bg-rose-50 font-medium cursor-pointer">
                                            Batal
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-xs text-slate-500">Tidak ada data antrean untuk filter tanggal/unit yang dipilih.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
