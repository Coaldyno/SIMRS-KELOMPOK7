<?php

namespace Database\Seeders;

use App\Models\Billing;
use App\Models\Doctor;
use App\Models\Icd10Code;
use App\Models\MedicalRecord;
use App\Models\Medicine;
use App\Models\Patient;
use App\Models\Polyclinic;
use App\Models\Prescription;
use App\Models\PrescriptionItem;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $defaultPassword = Hash::make('password');

        $admin = User::updateOrCreate(['username' => 'admin'], [
            'name' => 'Aulia (Admin & Master Data)',
            'email' => 'aulia.admin@rsudsehatsentosa.id',
            'role' => 'admin',
            'is_active' => true,
            'password' => $defaultPassword,
        ]);

        $loket = User::updateOrCreate(['username' => 'loket'], [
            'name' => 'Zaka (Petugas Loket IRJ)',
            'email' => 'zaka.loket@rsudsehatsentosa.id',
            'role' => 'loket',
            'is_active' => true,
            'password' => $defaultPassword,
        ]);

        $perawat = User::updateOrCreate(['username' => 'perawat'], [
            'name' => 'Ns. Agnes, S.Kep (Perawat Poli)',
            'email' => 'agnes.perawat@rsudsehatsentosa.id',
            'role' => 'perawat',
            'is_active' => true,
            'password' => $defaultPassword,
        ]);

        $dokterUser1 = User::updateOrCreate(['username' => 'dokter'], [
            'name' => 'dr. Hendra Wijaya, Sp.PD',
            'email' => 'hendra.sppd@rsudsehatsentosa.id',
            'role' => 'dokter',
            'is_active' => true,
            'password' => $defaultPassword,
        ]);

        $dokterUser2 = User::updateOrCreate(['username' => 'dokter.umum'], [
            'name' => 'dr. Ratna Sari',
            'email' => 'ratna.umum@rsudsehatsentosa.id',
            'role' => 'dokter',
            'is_active' => true,
            'password' => $defaultPassword,
        ]);

        $farmasi = User::updateOrCreate(['username' => 'farmasi'], [
            'name' => 'apt. Audrey, S.Farm (Farmasi IRJ)',
            'email' => 'audrey.farmasi@rsudsehatsentosa.id',
            'role' => 'farmasi',
            'is_active' => true,
            'password' => $defaultPassword,
        ]);

        $kasir = User::updateOrCreate(['username' => 'kasir'], [
            'name' => 'Dino (Kasir & Klaim JKN)',
            'email' => 'dino.kasir@rsudsehatsentosa.id',
            'role' => 'kasir',
            'is_active' => true,
            'password' => $defaultPassword,
        ]);

        $polyclinicsData = [
            ['code' => 'POLI-UMUM', 'queue_prefix' => 'A', 'name' => 'Poliklinik Umum', 'room_location' => 'Lt. 1 Gedung IRJ - R.101', 'registration_fee' => 25000],
            ['code' => 'POLI-PDL', 'queue_prefix' => 'B', 'name' => 'Poliklinik Penyakit Dalam', 'room_location' => 'Lt. 1 Gedung IRJ - R.102', 'registration_fee' => 35000],
            ['code' => 'POLI-ANAK', 'queue_prefix' => 'C', 'name' => 'Poliklinik Kesehatan Anak', 'room_location' => 'Lt. 1 Gedung IRJ - R.103', 'registration_fee' => 35000],
            ['code' => 'POLI-GIGI', 'queue_prefix' => 'D', 'name' => 'Poliklinik Gigi & Mulut', 'room_location' => 'Lt. 1 Gedung IRJ - R.104', 'registration_fee' => 30000],
            ['code' => 'POLI-JTG', 'queue_prefix' => 'E', 'name' => 'Poliklinik Jantung & Pembuluh Darah', 'room_location' => 'Lt. 2 Gedung IRJ - R.201', 'registration_fee' => 40000],
        ];

        $polyclinics = [];
        foreach ($polyclinicsData as $item) {
            $polyclinics[$item['code']] = Polyclinic::updateOrCreate(
                ['code' => $item['code']],
                $item + ['is_active' => true]
            );
        }

        $doctorsData = [
            ['sip_number' => '503/SIP.DOK/001/2026', 'user_id' => $dokterUser2->id, 'polyclinic_id' => $polyclinics['POLI-UMUM']->id, 'name' => 'dr. Ratna Sari', 'specialization' => 'Dokter Umum', 'consultation_fee' => 60000, 'schedule_notes' => 'Senin - Sabtu, 08:00 - 14:00'],
            ['sip_number' => '503/SIP.DOK/002/2026', 'user_id' => null, 'polyclinic_id' => $polyclinics['POLI-UMUM']->id, 'name' => 'dr. Bagus Prakoso', 'specialization' => 'Dokter Umum', 'consultation_fee' => 60000, 'schedule_notes' => 'Senin - Jumat, 13:00 - 17:00'],
            ['sip_number' => '503/SIP.DOK/003/2026', 'user_id' => $dokterUser1->id, 'polyclinic_id' => $polyclinics['POLI-PDL']->id, 'name' => 'dr. Hendra Wijaya, Sp.PD', 'specialization' => 'Spesialis Penyakit Dalam', 'consultation_fee' => 125000, 'schedule_notes' => 'Senin - Jumat, 08:30 - 13:30'],
            ['sip_number' => '503/SIP.DOK/004/2026', 'user_id' => null, 'polyclinic_id' => $polyclinics['POLI-ANAK']->id, 'name' => 'dr. Clara Kusuma, Sp.A', 'specialization' => 'Spesialis Anak', 'consultation_fee' => 125000, 'schedule_notes' => 'Senin - Sabtu, 09:00 - 14:00'],
            ['sip_number' => '503/SIP.DOK/005/2026', 'user_id' => null, 'polyclinic_id' => $polyclinics['POLI-GIGI']->id, 'name' => 'drg. Dimas Aditya, Sp.KG', 'specialization' => 'Spesialis Konservasi Gigi', 'consultation_fee' => 110000, 'schedule_notes' => 'Selasa - Sabtu, 08:00 - 13:00'],
            ['sip_number' => '503/SIP.DOK/006/2026', 'user_id' => null, 'polyclinic_id' => $polyclinics['POLI-JTG']->id, 'name' => 'dr. Farhan Akbar, Sp.JP', 'specialization' => 'Spesialis Jantung & Pembuluh Darah', 'consultation_fee' => 150000, 'schedule_notes' => 'Senin, Rabu, Jumat, 09:00 - 13:00'],
        ];

        $doctors = [];
        foreach ($doctorsData as $doc) {
            $doctors[$doc['sip_number']] = Doctor::updateOrCreate(
                ['sip_number' => $doc['sip_number']],
                $doc + ['is_active' => true]
            );
        }

        $medicinesData = [
            ['code' => 'OBT-001', 'name' => 'Paracetamol 500 mg', 'category' => 'Analgesik / Antipiretik', 'unit' => 'Tablet', 'price' => 1500, 'stock' => 450],
            ['code' => 'OBT-002', 'name' => 'Amoxicillin Trihydrate 500 mg', 'category' => 'Antibiotik', 'unit' => 'Kapsul', 'price' => 2500, 'stock' => 300],
            ['code' => 'OBT-003', 'name' => 'Amlodipine Besylate 5 mg', 'category' => 'Antihipertensi', 'unit' => 'Tablet', 'price' => 2200, 'stock' => 380],
            ['code' => 'OBT-004', 'name' => 'Amlodipine Besylate 10 mg', 'category' => 'Antihipertensi', 'unit' => 'Tablet', 'price' => 3000, 'stock' => 250],
            ['code' => 'OBT-005', 'name' => 'Metformin HCl 500 mg', 'category' => 'Antidiabetes', 'unit' => 'Tablet', 'price' => 1800, 'stock' => 400],
            ['code' => 'OBT-006', 'name' => 'Omeprazole 20 mg', 'category' => 'Gastrointestinal', 'unit' => 'Kapsul', 'price' => 3200, 'stock' => 260],
            ['code' => 'OBT-007', 'name' => 'Lansoprazole 30 mg', 'category' => 'Gastrointestinal', 'unit' => 'Kapsul', 'price' => 4500, 'stock' => 180],
            ['code' => 'OBT-008', 'name' => 'Cetirizine HCl 10 mg', 'category' => 'Antihistamin', 'unit' => 'Tablet', 'price' => 2000, 'stock' => 320],
            ['code' => 'OBT-009', 'name' => 'Cefixime 200 mg', 'category' => 'Antibiotik', 'unit' => 'Kapsul', 'price' => 6500, 'stock' => 160],
            ['code' => 'OBT-010', 'name' => 'Ibuprofen 400 mg', 'category' => 'NSAID', 'unit' => 'Tablet', 'price' => 2100, 'stock' => 290],
            ['code' => 'OBT-011', 'name' => 'Asam Mefenamat 500 mg', 'category' => 'Analgesik', 'unit' => 'Kaplet', 'price' => 2300, 'stock' => 310],
            ['code' => 'OBT-012', 'name' => 'Simvastatin 20 mg', 'category' => 'Antihiperlipidemia', 'unit' => 'Tablet', 'price' => 2800, 'stock' => 240],
            ['code' => 'OBT-013', 'name' => 'Ambroxol HCl Sirup 15mg/5ml (60 ml)', 'category' => 'Mukolitik', 'unit' => 'Botol', 'price' => 18500, 'stock' => 95],
            ['code' => 'OBT-014', 'name' => 'Salbutamol Sulfate 2 mg', 'category' => 'Bronkodilator', 'unit' => 'Tablet', 'price' => 1600, 'stock' => 200],
            ['code' => 'OBT-015', 'name' => 'Oralit 200 ml Garam Elektrolit', 'category' => 'Elektrolit', 'unit' => 'Sachet', 'price' => 2500, 'stock' => 350],
            ['code' => 'OBT-016', 'name' => 'Vitamin B Kompleks + C', 'category' => 'Suplemen Medis', 'unit' => 'Kaplet', 'price' => 1900, 'stock' => 500],
        ];

        $medicines = [];
        foreach ($medicinesData as $med) {
            $medicines[$med['code']] = Medicine::updateOrCreate(
                ['code' => $med['code']],
                $med + ['is_active' => true]
            );
        }

        $icd10Data = [
            ['code' => 'J06.9', 'name_id' => 'Infeksi Saluran Pernapasan Akut (ISPA) tidak spesifik', 'name_en' => 'Acute upper respiratory infection, unspecified'],
            ['code' => 'I10', 'name_id' => 'Hipertensi Esensial (Primer)', 'name_en' => 'Essential (primary) hypertension'],
            ['code' => 'E11.9', 'name_id' => 'Diabetes Melitus Tipe 2 tanpa komplikasi', 'name_en' => 'Type 2 diabetes mellitus without complications'],
            ['code' => 'K29.7', 'name_id' => 'Gastritis tidak spesifik (Dispepsia/Maag)', 'name_en' => 'Gastritis, unspecified'],
            ['code' => 'K30', 'name_id' => 'Dispepsia Fungsional', 'name_en' => 'Functional dyspepsia'],
            ['code' => 'A09', 'name_id' => 'Gastroenteritis & Kolitis Infeksi (Diare Akut)', 'name_en' => 'Infectious gastroenteritis and colitis'],
            ['code' => 'J02.9', 'name_id' => 'Faringitis Akut tidak spesifik', 'name_en' => 'Acute pharyngitis, unspecified'],
            ['code' => 'J45.9', 'name_id' => 'Asma Bronkial tidak spesifik', 'name_en' => 'Asthma, unspecified'],
            ['code' => 'K04.0', 'name_id' => 'Pulpitis (Radang Pulpa Gigi)', 'name_en' => 'Pulpitis'],
            ['code' => 'K02.9', 'name_id' => 'Karies Gigi tidak spesifik', 'name_en' => 'Dental caries, unspecified'],
            ['code' => 'R50.9', 'name_id' => 'Demam (Febris) tidak spesifik', 'name_en' => 'Fever, unspecified'],
            ['code' => 'M79.1', 'name_id' => 'Mialgia (Nyeri Otot)', 'name_en' => 'Myalgia'],
            ['code' => 'E78.5', 'name_id' => 'Hiperlipidemia (Kolesterol Tinggi)', 'name_en' => 'Hyperlipidaemia, unspecified'],
            ['code' => 'I20.9', 'name_id' => 'Angina Pektoris tidak spesifik', 'name_en' => 'Angina pectoris, unspecified'],
            ['code' => 'I50.9', 'name_id' => 'Gagal Jantung Kongestif (CHF)', 'name_en' => 'Heart failure, unspecified'],
            ['code' => 'G43.9', 'name_id' => 'Migrain tidak spesifik', 'name_en' => 'Migraine, unspecified'],
            ['code' => 'N39.0', 'name_id' => 'Infeksi Saluran Kemih (ISK)', 'name_en' => 'Urinary tract infection, site not specified'],
            ['code' => 'L23.9', 'name_id' => 'Dermatitis Kontak Alergi', 'name_en' => 'Allergic contact dermatitis'],
        ];

        foreach ($icd10Data as $icd) {
            Icd10Code::updateOrCreate(['code' => $icd['code']], $icd);
        }

        $patientsData = [
            [
                'rm_number' => 'RM-2026-0001',
                'nik' => '3578011405800001',
                'kk_number' => '3578010101100001',
                'bpjs_number' => '0001458923001',
                'name' => 'Budi Santoso',
                'gender' => 'L',
                'birth_place' => 'Surabaya',
                'birth_date' => '1980-05-14',
                'blood_type' => 'O',
                'phone' => '081234567801',
                'address' => 'Jl. Dharmawangsa No. 42, Kec. Gubeng, Surabaya',
                'allergies' => 'Alergi Antibiotik Golongan Penisilin (Amoxicillin)',
            ],
            [
                'rm_number' => 'RM-2026-0002',
                'nik' => '3578025208920002',
                'kk_number' => '3578020505150002',
                'bpjs_number' => null,
                'name' => 'Siti Aminah',
                'gender' => 'P',
                'birth_place' => 'Sidoarjo',
                'birth_date' => '1992-08-12',
                'blood_type' => 'A',
                'phone' => '081355667788',
                'address' => 'Perum Griya Asri Blok C-12, Waru, Sidoarjo',
                'allergies' => null,
            ],
            [
                'rm_number' => 'RM-2026-0003',
                'nik' => '3578032111680003',
                'kk_number' => '3578030203050003',
                'bpjs_number' => '0001458923099',
                'name' => 'H. Bambang Suryono',
                'gender' => 'L',
                'birth_place' => 'Malang',
                'birth_date' => '1968-11-21',
                'blood_type' => 'B',
                'phone' => '081299887711',
                'address' => 'Jl. Ketintang Baru IV No. 18, Wonokromo, Surabaya',
                'allergies' => null,
            ],
            [
                'rm_number' => 'RM-2026-0004',
                'nik' => '3578046403010004',
                'kk_number' => '3578041109220004',
                'bpjs_number' => null,
                'name' => 'Nadia Maharani',
                'gender' => 'P',
                'birth_place' => 'Gresik',
                'birth_date' => '2001-03-24',
                'blood_type' => 'AB',
                'phone' => '085733221144',
                'address' => 'Jl. Raya Manyar Kertoarjo No. 89, Surabaya',
                'allergies' => 'NSAID dosis tinggi (Ibuprofen)',
            ],
            [
                'rm_number' => 'RM-2026-0005',
                'nik' => '3578051907750005',
                'kk_number' => '3578050908080005',
                'bpjs_number' => '0001458923455',
                'name' => 'Agus Setiawan',
                'gender' => 'L',
                'birth_place' => 'Lamongan',
                'birth_date' => '1975-07-19',
                'blood_type' => 'O',
                'phone' => '082144556677',
                'address' => 'Jl. Rungkut Industri Kidul No. 15, Surabaya',
                'allergies' => null,
            ],
        ];

        $patients = [];
        foreach ($patientsData as $pat) {
            $patients[$pat['rm_number']] = Patient::updateOrCreate(['rm_number' => $pat['rm_number']], $pat);
        }

        if (Registration::query()->count() === 0) {
            $today = now()->toDateString();

            // 1. Pasien Umum Selesai & Sudah Tebus Obat -> Menunggu Pembayaran di Kasir (Dino)
            $reg1 = Registration::create([
                'registration_number' => 'REG-'.str_replace('-', '', $today).'-0001',
                'registration_date' => $today,
                'queue_number' => 1,
                'queue_code' => 'A-001',
                'patient_id' => $patients['RM-2026-0002']->id,
                'polyclinic_id' => $polyclinics['POLI-UMUM']->id,
                'doctor_id' => $doctors['503/SIP.DOK/001/2026']->id,
                'registered_by' => $loket->id,
                'registration_channel' => 'loket',
                'payment_type' => 'umum',
                'guarantor_notes' => 'Pasien Mandiri',
                'complaint_initial' => 'Demam dan batuk berdahak 3 hari',
                'status' => 'selesai',
                'called_at' => now()->subMinutes(50),
                'completed_at' => now()->subMinutes(30),
            ]);

            $mr1 = MedicalRecord::create([
                'registration_id' => $reg1->id,
                'patient_id' => $reg1->patient_id,
                'doctor_id' => $reg1->doctor_id,
                'nurse_id' => $perawat->id,
                'blood_pressure' => '118/76',
                'temperature' => 38.1,
                'weight' => 56.0,
                'height' => 160.0,
                'pulse' => 88,
                'respiratory_rate' => 20,
                'nurse_notes' => 'Pasien tampak lemas ringan, mukosa faring hiperemis.',
                'ttv_recorded_at' => now()->subMinutes(48),
                'subjective' => 'Demam naik turun sejak 3 hari lalu disertai batuk berdahak dan nyeri tenggorokan.',
                'objective' => 'KU cukup, kompos mentis, faring hiperemis (+), tonsil T1-T1, ronki (-/-).',
                'icd10_code' => 'J06.9',
                'diagnosis_name' => 'Infeksi Saluran Pernapasan Akut (ISPA) tidak spesifik',
                'plan' => 'Terapi simtomatik antipiretik & mukolitik, istirahat cukup, hidrasi hangat.',
                'follow_up_type' => 'selesai_layanan',
                'has_prescription' => true,
                'examined_at' => now()->subMinutes(30),
            ]);

            $presc1 = Prescription::create([
                'prescription_number' => 'RSP-'.str_replace('-', '', $today).'-0001',
                'registration_id' => $reg1->id,
                'medical_record_id' => $mr1->id,
                'pharmacist_id' => $farmasi->id,
                'status' => 'diserahkan',
                'review_patient' => true,
                'review_drug' => true,
                'review_dose' => true,
                'pharmacy_notes' => 'Edukasi aturan pakai sesudah makan telah disampaikan.',
                'dispensed_at' => now()->subMinutes(15),
            ]);

            PrescriptionItem::create([
                'prescription_id' => $presc1->id,
                'medicine_id' => $medicines['OBT-001']->id,
                'quantity' => 10,
                'dosage' => '3 x 1 Tablet',
                'instructions' => 'Sesudah makan bila demam',
                'unit_price' => 1500,
                'subtotal' => 15000,
            ]);

            PrescriptionItem::create([
                'prescription_id' => $presc1->id,
                'medicine_id' => $medicines['OBT-013']->id,
                'quantity' => 1,
                'dosage' => '3 x 5 ml (1 sendok takar)',
                'instructions' => 'Sesudah makan',
                'unit_price' => 18500,
                'subtotal' => 18500,
            ]);

            Billing::syncFromRegistration($reg1);

            // 2. Pasien BPJS Check-In APM Selesai Periksa -> Menunggu Penyerahan Obat di Farmasi (Audrey)
            $reg2 = Registration::create([
                'registration_number' => 'REG-'.str_replace('-', '', $today).'-0002',
                'registration_date' => $today,
                'queue_number' => 1,
                'queue_code' => 'B-001',
                'patient_id' => $patients['RM-2026-0001']->id,
                'polyclinic_id' => $polyclinics['POLI-PDL']->id,
                'doctor_id' => $doctors['503/SIP.DOK/003/2026']->id,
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

            $mr2 = MedicalRecord::create([
                'registration_id' => $reg2->id,
                'patient_id' => $reg2->patient_id,
                'doctor_id' => $reg2->doctor_id,
                'nurse_id' => $perawat->id,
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

            $presc2 = Prescription::create([
                'prescription_number' => 'RSP-'.str_replace('-', '', $today).'-0002',
                'registration_id' => $reg2->id,
                'medical_record_id' => $mr2->id,
                'status' => 'menunggu',
            ]);

            PrescriptionItem::create([
                'prescription_id' => $presc2->id,
                'medicine_id' => $medicines['OBT-004']->id,
                'quantity' => 30,
                'dosage' => '1 x 1 Tablet (Malam)',
                'instructions' => 'Diminum rutin setiap malam',
                'unit_price' => 3000,
                'subtotal' => 90000,
            ]);

            Billing::syncFromRegistration($reg2);

            // 3. Pasien BPJS Tanpa Resep Obat -> Langsung Menunggu Verifikasi Klaim JKN di Kasir (Dino)
            $reg3 = Registration::create([
                'registration_number' => 'REG-'.str_replace('-', '', $today).'-0003',
                'registration_date' => $today,
                'queue_number' => 2,
                'queue_code' => 'B-002',
                'patient_id' => $patients['RM-2026-0003']->id,
                'polyclinic_id' => $polyclinics['POLI-PDL']->id,
                'doctor_id' => $doctors['503/SIP.DOK/003/2026']->id,
                'registered_by' => $loket->id,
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

            MedicalRecord::create([
                'registration_id' => $reg3->id,
                'patient_id' => $reg3->patient_id,
                'doctor_id' => $reg3->doctor_id,
                'nurse_id' => $perawat->id,
                'blood_pressure' => '124/80',
                'temperature' => 36.5,
                'weight' => 68.0,
                'height' => 165.0,
                'pulse' => 76,
                'respiratory_rate' => 18,
                'nurse_notes' => 'GDP 112 mg/dL terkontrol baik.',
                'ttv_recorded_at' => now()->subMinutes(22),
                'subjective' => 'Tidak ada keluhan akut, pasien membawa hasil lab luar GDP terkontrol dan stok obat rumah masih cukup.',
                'objective' => 'KU baik, TD 124/80 mmHg, neuropati perifer (-).',
                'icd10_code' => 'E11.9',
                'diagnosis_name' => 'Diabetes Melitus Tipe 2 tanpa komplikasi',
                'plan' => 'Edukasi pengaturan pola makan & olahraga teratur, tanpa tambahan obat hari ini.',
                'follow_up_type' => 'selesai_layanan',
                'has_prescription' => false,
                'examined_at' => now()->subMinutes(8),
            ]);

            Billing::syncFromRegistration($reg3);

            // 4. Pasien Menunggu di Poliklinik -> Siap Dipanggil Perawat & Dokter (Agnes)
            Registration::create([
                'registration_number' => 'REG-'.str_replace('-', '', $today).'-0004',
                'registration_date' => $today,
                'queue_number' => 2,
                'queue_code' => 'A-002',
                'patient_id' => $patients['RM-2026-0004']->id,
                'polyclinic_id' => $polyclinics['POLI-UMUM']->id,
                'doctor_id' => $doctors['503/SIP.DOK/001/2026']->id,
                'registered_by' => $loket->id,
                'registration_channel' => 'loket',
                'payment_type' => 'umum',
                'guarantor_notes' => 'Pasien Umum',
                'complaint_initial' => 'Nyeri ulu hati dan mual sejak kemarin malam',
                'status' => 'menunggu',
            ]);
        }
    }
}
