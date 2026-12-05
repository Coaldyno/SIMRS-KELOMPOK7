<?php

namespace App\Http\Controllers;

use App\Models\Billing;
use App\Models\Medicine;
use App\Models\Prescription;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PharmacyController extends Controller
{
    public function index(Request $request): View
    {
        $date = $request->query('date', now()->toDateString());
        $status = $request->query('status');

        $prescriptions = Prescription::query()
            ->with([
                'registration.patient',
                'registration.polyclinic',
                'registration.doctor',
                'medicalRecord',
                'items.medicine',
                'pharmacist',
            ])
            ->whereHas('registration', fn ($q) => $q->whereDate('registration_date', $date))
            ->when($status, fn ($q) => $q->where('status', $status))
            ->orderByRaw("FIELD(status, 'menunggu', 'ditelaah', 'diserahkan')")
            ->orderBy('id')
            ->get();

        $counts = [
            'total' => $prescriptions->count(),
            'menunggu' => $prescriptions->whereIn('status', ['menunggu', 'ditelaah'])->count(),
            'diserahkan' => $prescriptions->where('status', 'diserahkan')->count(),
        ];

        return view('pharmacy.index', compact('prescriptions', 'date', 'status', 'counts'));
    }

    public function show(Prescription $prescription): View
    {
        if ($prescription->status === 'menunggu') {
            $prescription->update(['status' => 'ditelaah']);
        }

        $prescription->load([
            'registration.patient',
            'registration.polyclinic',
            'registration.doctor',
            'medicalRecord',
            'items.medicine',
            'pharmacist',
        ]);

        return view('pharmacy.show', compact('prescription'));
    }

    public function dispense(Request $request, Prescription $prescription): RedirectResponse
    {
        if ($prescription->status === 'diserahkan') {
            return redirect()->route('pharmacy.show', $prescription)
                ->with('error', 'Resep obat ini sudah tercatat diserahkan sebelumnya.');
        }

        $validated = $request->validate([
            'review_patient' => ['required', 'accepted'],
            'review_drug' => ['required', 'accepted'],
            'review_dose' => ['required', 'accepted'],
            'pharmacy_notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'review_patient.accepted' => 'Telaah Tepat Identitas Pasien wajib dicentang sebelum penyerahan obat.',
            'review_drug.accepted' => 'Telaah Tepat Obat & Alergi wajib dicentang sebelum penyerahan obat.',
            'review_dose.accepted' => 'Telaah Tepat Dosis & Aturan Pakai wajib dicentang sebelum penyerahan obat.',
        ]);

        $prescription->load('items.medicine', 'registration');

        foreach ($prescription->items as $item) {
            if ($item->medicine->stock < $item->quantity) {
                return back()->withInput()->with(
                    'error',
                    "Stok {$item->medicine->name} tidak mencukupi (tersedia {$item->medicine->stock}, dibutuhkan {$item->quantity})."
                );
            }
        }

        DB::transaction(function () use ($prescription, $validated, $request) {
            foreach ($prescription->items as $item) {
                Medicine::query()
                    ->where('id', $item->medicine_id)
                    ->decrement('stock', $item->quantity);
            }

            $prescription->update([
                'pharmacist_id' => $request->user()->id,
                'status' => 'diserahkan',
                'review_patient' => true,
                'review_drug' => true,
                'review_dose' => true,
                'pharmacy_notes' => $validated['pharmacy_notes'] ?? null,
                'dispensed_at' => now(),
            ]);

            Billing::syncFromRegistration($prescription->registration);
        });

        return redirect()->route('pharmacy.index')
            ->with('success', "Obat untuk E-Resep {$prescription->prescription_number} ({$prescription->registration->patient->name}) telah diserahkan. Pasien diteruskan ke Kasir / Verifikasi Klaim.");
    }

    public function printLabel(Prescription $prescription): View
    {
        $prescription->load([
            'registration.patient',
            'registration.polyclinic',
            'registration.doctor',
            'items.medicine',
            'pharmacist',
        ]);

        return view('pharmacy.label', compact('prescription'));
    }
}
