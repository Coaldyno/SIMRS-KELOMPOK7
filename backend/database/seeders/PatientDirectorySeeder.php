<?php

namespace Database\Seeders;

use App\Models\Patient;
use Illuminate\Database\Seeder;

class PatientDirectorySeeder extends Seeder
{
    public function run(): void
    {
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

        foreach ($patientsData as $pat) {
            Patient::updateOrCreate(['rm_number' => $pat['rm_number']], $pat);
        }
    }
}
