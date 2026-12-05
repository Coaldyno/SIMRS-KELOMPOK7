@extends('layouts.app')

@section('title', 'Antrean E-Resep Farmasi IRJ')
@section('page_title', 'Depo Farmasi Rawat Jalan — Antrean E-Resep')
@section('page_subtitle', 'Daftar resep elektronik yang masuk dari poliklinik, telaah farmasetik, dan konfirmasi penyerahan obat')

@section('content')
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-5">
        <div class="bg-white border border-slate-200 rounded p-3.5">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Total E-Resep Masuk</div>
            <div class="text-xl font-bold code-data text-slate-900 mt-0.5">{{ $counts['total'] }}</div>
        </div>
        <div class="bg-white border border-amber-200 rounded p-3.5">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-amber-800">Menunggu / Sedang Ditelaah</div>
            <div class="text-xl font-bold code-data text-amber-800 mt-0.5">{{ $counts['menunggu'] }}</div>
        </div>
        <div class="bg-white border border-emerald-200 rounded p-3.5">
            <div class="text-[11px] font-semibold uppercase tracking-wider text-emerald-800">Obat Telah Diserahkan</div>
            <div class="text-xl font-bold code-data text-emerald-800 mt-0.5">{{ $counts['diserahkan'] }}</div>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded p-4 mb-5">
        <form method="GET" action="{{ route('pharmacy.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-end">
            <div>
                <label class="block text-[11px] font-semibold uppercase text-slate-600 mb-1">Tanggal Resep</label>
                <input type="date" name="date" value="{{ $date }}" class="w-full px-3 py-1.5 text-xs code-data border border-slate-300 rounded">
            </div>
            <div>
                <label class="block text-[11px] font-semibold uppercase text-slate-600 mb-1">Status Penyerahan</label>
                <select name="status" class="w-full px-3 py-1.5 text-xs border border-slate-300 rounded bg-white">
                    <option value="">Semua Status</option>
                    <option value="menunggu" @selected($status === 'menunggu')>Menunggu Telaah</option>
                    <option value="ditelaah" @selected($status === 'ditelaah')>Sedang Disiapkan</option>
                    <option value="diserahkan" @selected($status === 'diserahkan')>Sudah Diserahkan</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 py-1.5 px-3 rounded bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold cursor-pointer">
                    Terapkan Filter
                </button>
                <a href="{{ route('pharmacy.index') }}" class="py-1.5 px-3 rounded border border-slate-300 text-slate-700 hover:bg-slate-100 text-xs font-medium">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <div class="bg-white border border-slate-200 rounded overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 text-[11px] font-semibold uppercase tracking-wider text-slate-500 bg-slate-50">
                        <th class="py-2.5 px-4">No. Resep</th>
                        <th class="py-2.5 px-3">Pasien & Alergi</th>
                        <th class="py-2.5 px-3">Asal Poli & Dokter</th>
                        <th class="py-2.5 px-3">Jumlah Item & Nilai Obat</th>
                        <th class="py-2.5 px-3">Status Resep</th>
                        <th class="py-2.5 px-4 text-right">Tindakan Farmasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($prescriptions as $presc)
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-2.5 px-4 whitespace-nowrap">
                                <div class="font-bold code-data text-slate-900">{{ $presc->prescription_number }}</div>
                                <div class="text-[11px] text-slate-500 code-data">Antrean Poli: {{ $presc->registration->queue_code }}</div>
                            </td>
                            <td class="py-2.5 px-3">
                                <div class="font-semibold text-slate-900">{{ $presc->registration->patient->name }}</div>
                                <div class="text-[11px] text-slate-500 code-data">
                                    {{ $presc->registration->patient->rm_number }} · {{ strtoupper($presc->registration->payment_type) }}
                                </div>
                                @if($presc->registration->patient->allergies)
                                    <span class="mt-0.5 inline-block px-1.5 py-0.5 rounded bg-rose-50 border border-rose-200 text-[10px] font-semibold text-rose-800">
                                        Alergi: {{ $presc->registration->patient->allergies }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-2.5 px-3">
                                <div class="font-medium text-slate-800">{{ $presc->registration->polyclinic->name }}</div>
                                <div class="text-[11px] text-slate-500">{{ $presc->registration->doctor->name }}</div>
                            </td>
                            <td class="py-2.5 px-3 code-data">
                                <div class="font-semibold text-slate-900">{{ $presc->items->count() }} item sediaan</div>
                                <div class="text-[11px] text-slate-600">Rp {{ number_format($presc->totalAmount(), 0, ',', '.') }}</div>
                            </td>
                            <td class="py-2.5 px-3 whitespace-nowrap">
                                @php
                                    $pBadge = match($presc->status) {
                                        'menunggu' => 'bg-amber-50 text-amber-800 border-amber-200',
                                        'ditelaah' => 'bg-sky-50 text-sky-800 border-sky-200',
                                        'diserahkan' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                        default => 'bg-slate-100 text-slate-700 border-slate-300',
                                    };
                                @endphp
                                <span class="inline-block px-2 py-0.5 text-[11px] font-semibold uppercase rounded border {{ $pBadge }}">
                                    {{ $presc->status }}
                                </span>
                                @if($presc->dispensed_at)
                                    <div class="text-[10px] code-data text-slate-500 mt-0.5">{{ $presc->dispensed_at->format('H:i') }} WIB</div>
                                @endif
                            </td>
                            <td class="py-2.5 px-4 text-right whitespace-nowrap space-x-1">
                                @if($presc->status !== 'diserahkan')
                                    <a href="{{ route('pharmacy.show', $presc) }}" class="inline-block px-3 py-1.5 rounded bg-teal-700 hover:bg-teal-800 text-white font-semibold">
                                        Telaah & Siapkan Obat
                                    </a>
                                @else
                                    <a href="{{ route('pharmacy.show', $presc) }}" class="inline-block px-2.5 py-1 rounded border border-slate-300 text-slate-700 hover:bg-slate-100 font-medium">
                                        Detail Resep
                                    </a>
                                    <a href="{{ route('pharmacy.label', $presc) }}" target="_blank" class="inline-block px-2.5 py-1 rounded border border-slate-300 text-slate-700 hover:bg-slate-100 font-medium">
                                        Etiket
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-xs text-slate-500">Tidak ada antrean E-Resep masuk pada tanggal/status ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
