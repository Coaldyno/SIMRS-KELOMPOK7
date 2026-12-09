<?php

namespace Database\Seeders;

use App\Models\Billing;
use App\Models\Doctor;
use App\Models\MedicalRecord;
use App\Models\Medicine;
use App\Models\Patient;
use App\Models\Polyclinic;
use App\Models\Prescription;
use App\Models\PrescriptionItem;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            MasterAndUserSeeder::class,
            MedicineFormularySeeder::class,
            Icd10CatalogSeeder::class,
            PatientDirectorySeeder::class,
        ] as $seederClass) {
            if (class_exists($seederClass)) {
                $this->call($seederClass);
            }
        }

        if (
            ! class_exists(Registration::class)
            || ! class_exists(Patient::class)
            || ! class_exists(Polyclinic::class)
            || ! class_exists(Doctor::class)
            || Registration::query()->count() > 0
        ) {
            return;
        }

        $loket = User::query()->where('username', 'loket')->first();
        $perawat = User::query()->where('username', 'perawat')->first();
        $farmasi = User::query()->where('username', 'farmasi')->first();

        $poliUmum = Polyclinic::query()->where('code', 'POLI-UMUM')->first();
        $poliPdl = Polyclinic::query()->where('code', 'POLI-PDL')->first();
        $drRatna = Doctor::query()->where('sip_number', '503/SIP.DOK/001/2026')->first();
        $drHendra = Doctor::query()->where('sip_number', '503/SIP.DOK/003/2026')->first();

        $p1 = Patient::query()->where('rm_number', 'RM-2026-0001')->first();
        $p2 = Patient::query()->where('rm_number', 'RM-2026-0002')->first();
        $p3 = Patient::query()->where('rm_number', 'RM-2026-0003')->first();
        $p4 = Patient::query()->where('rm_number', 'RM-2026-0004')->first();

        if (! $poliUmum || ! $poliPdl || ! $drRatna || ! $drHendra || ! $p1 || ! $p2 || ! $p3 || ! $p4) {
            return;
        }

        $today = now()->toDateString();
        $compact = str_replace('-', '', $today);

        // 1. Pasien Umum Selesai & Sudah Tebus Obat -> Siap Bayar di Kasir Dino
        $reg1 = Registration::create([
            'registration_number' => "REG-{$compact}-0001",
            'registration_date' => $today,
            'queue_number' => 1,
            'queue_code' => 'A-001',
            'patient_id' => $p2->id,
            'polyclinic_id' => $poliUmum->id,
            'doctor_id' => $drRatna->id,
            'registered_by' => $loket?->id,
            'registration_channel' => 'loket',
            'payment_type' => 'umum',
            'guarantor_notes' => 'Pasien Mandiri',
            'complaint_initial' => 'Demam dan batuk berdahak 3 hari',
            'status' => 'selesai',
            'called_at' => now()->subMinutes(50),
            'completed_at' => now()->subMinutes(30),
        ]);

        if (class_exists(MedicalRecord::class)) {
            $mr1 = MedicalRecord::create([
                'registration_id' => $reg1->id,
                'patient_id' => $reg1->patient_id,
                'doctor_id' => $reg1->doctor_id,
                'nurse_id' => $perawat?->id,
                'blood_pressure' => '118/76',
                'temperature' => 38.1,
                'weight' => 56.0,
                'height' => 160.0,
                'pulse' => 88,
                'respiratory_rate' => 20,
                'nurse_notes' => 'Pasien tampak lemas ringan, mukosa faring hiperemis.',
                'ttv_recorded_at' => now()->subMinutes(48),
                'subjective' => 'Demam naik turun sejak 3 hari disertai batuk berdahak dan nyeri tenggorokan.',
                'objective' => 'KU cukup, kompos mentis, faring hiperemis (+), tonsil T1-T1, ronki (-/-).',
                'icd10_code' => 'J06.9',
                'diagnosis_name' => 'Infeksi Saluran Pernapasan Akut (ISPA) tidak spesifik',
                'plan' => 'Terapi simtomatik antipiretik & mukolitik, istirahat cukup, hidrasi hangat.',
                'follow_up_type' => 'selesai_layanan',
                'has_prescription' => true,
                'examined_at' => now()->subMinutes(30),
            ]);

            $obt1 = class_exists(Medicine::class) ? Medicine::query()->where('code', 'OBT-001')->first() : null;
            $obt13 = class_exists(Medicine::class) ? Medicine::query()->where('code', 'OBT-013')->first() : null;

            if (class_exists(Prescription::class) && $obt1 && $obt13) {
                $presc1 = Prescription::create([
                    'prescription_number' => "RSP-{$compact}-0001",
                    'registration_id' => $reg1->id,
                    'medical_record_id' => $mr1->id,
                    'pharmacist_id' => $farmasi?->id,
                    'status' => 'diserahkan',
                    'review_patient' => true,
                    'review_drug' => true,
                    'review_dose' => true,
                    'pharmacy_notes' => 'Edukasi aturan pakai sesudah makan telah disampaikan.',
                    'dispensed_at' => now()->subMinutes(15),
                ]);

                PrescriptionItem::create([
                    'prescription_id' => $presc1->id,
                    'medicine_id' => $obt1->id,
                    'quantity' => 10,
                    'dosage' => '3 x 1 Tablet',
                    'instructions' => 'Sesudah makan bila demam',
                    'unit_price' => 1500,
                    'subtotal' => 15000,
                ]);

                PrescriptionItem::create([
                    'prescription_id' => $presc1->id,
                    'medicine_id' => $obt13->id,
                    'quantity' => 1,
                    'dosage' => '3 x 5 ml (1 sendok takar)',
                    'instructions' => 'Sesudah makan',
                    'unit_price' => 18500,
                    'subtotal' => 18500,
                ]);
            }
        }

        if (class_exists(Billing::class)) {
            Billing::syncFromRegistration($reg1);
        }

        // 2. Pasien BPJS Check-In APM Selesai Periksa -> Menunggu Penyerahan Obat di Farmasi Audrey
        $reg2 = Registration::create([
            'registration_number' => "REG-{$compact}-0002",
            'registration_date' => $today,
            'queue_number' => 1,
            'queue_code' => 'B-001',
            'patient_id' => $p1->id,
            'polyclinic_id' => $poliPdl->id,
            'doctor_id' => $drHendra->id,
            'registered_by' => null,
            'registration_channel' => 'apm',
            'payment_type' => 'bpjs',
            'guarantor_notes' => 'BPJS Kesehatan JKN',
            'referral_number' => '130104011226P000124',
            'sep_number' => '0123R0011226V000001',
            'fingerprint_verified' => true,
            'complaint_initial' => 'Kontrol rutin tekanan darah tinggi & tengkuk terasa berat',
            'status' => 'selesai',
            'called_at' => now()->subMinutes(35),
            'completed_at' => now()->subMinutes(12),
        ]);

        if (class_exists(MedicalRecord::class)) {
            $mr2 = MedicalRecord::create([
                'registration_id' => $reg2->id,
                'patient_id' => $reg2->patient_id,
                'doctor_id' => $reg2->doctor_id,
                'nurse_id' => $perawat?->id,
                'blood_pressure' => '154/94',
                'temperature' => 36.6,
                'weight' => 72.5,
                'height' => 168.0,
                'pulse' => 84,
                'respiratory_rate' => 18,
                'nurse_notes' => 'Perhatian: riwayat alergi Amoxicillin.',
                'ttv_recorded_at' => now()->subMinutes(32),
                'subjective' => 'Pasien kontrol rutin hipertensi, mengeluh tengkuk kaku sejak 2 hari terakhir.',
                'objective' => 'TD 154/94 mmHg, cor S1S2 tunggal reguler, pulmo vesikuler (+/+), edema ekstremitas (-).',
                'icd10_code' => 'I10',
                'diagnosis_name' => 'Hipertensi Esensial (Primer)',
                'plan' => 'Lanjutkan Amlodipine 10 mg 1x1 malam, diet rendah garam, kontrol ulang 1 bulan.',
                'follow_up_type' => 'kontrol_ulang',
                'follow_up_date' => now()->addDays(30)->toDateString(),
                'control_letter_number' => 'SKDP/2026/12/0001',
                'has_prescription' => true,
                'examined_at' => now()->subMinutes(12),
            ]);

            $obt4 = class_exists(Medicine::class) ? Medicine::query()->where('code', 'OBT-004')->first() : null;
            if (class_exists(Prescription::class) && $obt4) {
                $presc2 = Prescription::create([
                    'prescription_number' => "RSP-{$compact}-0002",
                    'registration_id' => $reg2->id,
                    'medical_record_id' => $mr2->id,
                    'status' => 'menunggu',
                ]);

                PrescriptionItem::create([
                    'prescription_id' => $presc2->id,
                    'medicine_id' => $obt4->id,
                    'quantity' => 30,
                    'dosage' => '1 x 1 Tablet (Malam)',
                    'instructions' => 'Diminum rutin setiap malam',
                    'unit_price' => 3000,
                    'subtotal' => 90000,
                ]);
            }
        }

        if (class_exists(Billing::class)) {
            Billing::syncFromRegistration($reg2);
        }

        // 3. Pasien BPJS Tanpa Resep Obat -> Langsung Menunggu Verifikasi Klaim JKN di Kasir Dino
        $reg3 = Registration::create([
            'registration_number' => "REG-{$compact}-0003",
            'registration_date' => $today,
            'queue_number' => 2,
            'queue_code' => 'B-002',
            'patient_id' => $p3->id,
            'polyclinic_id' => $poliPdl->id,
            'doctor_id' => $drHendra->id,
            'registered_by' => $loket?->id,
            'registration_channel' => 'loket',
            'payment_type' => 'bpjs',
            'guarantor_notes' => 'BPJS Kesehatan Mandiri',
            'referral_number' => '130104011226P000188',
            'sep_number' => '0123R0011226V000002',
            'fingerprint_verified' => true,
            'complaint_initial' => 'Konsultasi hasil cek gula darah puasa',
            'status' => 'selesai',
            'called_at' => now()->subMinutes(25),
            'completed_at' => now()->subMinutes(8),
        ]);

        if (class_exists(MedicalRecord::class)) {
            MedicalRecord::create([
                'registration_id' => $reg3->id,
                'patient_id' => $reg3->patient_id,
                'doctor_id' => $reg3->doctor_id,
                'nurse_id' => $perawat?->id,
                'blood_pressure' => '124/80',
                'temperature' => 36.5,
                'weight' => 68.0,
                'height' => 165.0,
                'pulse' => 76,
                'respiratory_rate' => 18,
                'nurse_notes' => 'GDP 112 mg/dL terkontrol baik.',
                'ttv_recorded_at' => now()->subMinutes(22),
                'subjective' => 'Tidak ada keluhan akut, membawa hasil lab GDP terkontrol dan stok obat masih cukup.',
                'objective' => 'KU baik, TD 124/80 mmHg, neuropati perifer (-).',
                'icd10_code' => 'E11.9',
                'diagnosis_name' => 'Diabetes Melitus Tipe 2 tanpa komplikasi',
                'plan' => 'Edukasi pengaturan pola makan & olahraga teratur, tanpa tambahan obat hari ini.',
                'follow_up_type' => 'selesai_layanan',
                'has_prescription' => false,
                'examined_at' => now()->subMinutes(8),
            ]);
        }

        if (class_exists(Billing::class)) {
            Billing::syncFromRegistration($reg3);
        }

        // 4. Pasien Menunggu di Poliklinik -> Siap Dipanggil Perawat & Dokter Agnes
        Registration::create([
            'registration_number' => "REG-{$compact}-0004",
            'registration_date' => $today,
            'queue_number' => 2,
            'queue_code' => 'A-002',
            'patient_id' => $p4->id,
            'polyclinic_id' => $poliUmum->id,
            'doctor_id' => $drRatna->id,
            'registered_by' => $loket?->id,
            'registration_channel' => 'loket',
            'payment_type' => 'umum',
            'guarantor_notes' => 'Pasien Umum',
            'complaint_initial' => 'Nyeri ulu hati dan mual sejak kemarin malam',
            'status' => 'menunggu',
        ]);
    }
}
