<?php

namespace Database\Seeders;

use App\Models\Medicine;
use Illuminate\Database\Seeder;

class MedicineFormularySeeder extends Seeder
{
    public function run(): void
    {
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
            ['code' => 'OBT-017', 'name' => 'Candesartan Cilexetil 8 mg', 'category' => 'Antihipertensi', 'unit' => 'Tablet', 'price' => 4800, 'stock' => 210],
            ['code' => 'OBT-018', 'name' => 'Bisoprolol Fumarate 5 mg', 'category' => 'Kardiovaskular', 'unit' => 'Tablet', 'price' => 3900, 'stock' => 175],
            ['code' => 'OBT-019', 'name' => 'Isosorbide Dinitrate (ISDN) 5 mg', 'category' => 'Kardiovaskular', 'unit' => 'Tablet', 'price' => 2000, 'stock' => 190],
            ['code' => 'OBT-020', 'name' => 'Clopidogrel 75 mg', 'category' => 'Antiplatelet', 'unit' => 'Tablet', 'price' => 7500, 'stock' => 140],
            ['code' => 'OBT-021', 'name' => 'Glimepiride 2 mg', 'category' => 'Antidiabetes', 'unit' => 'Tablet', 'price' => 2900, 'stock' => 260],
            ['code' => 'OBT-022', 'name' => 'Allopurinol 100 mg', 'category' => 'Antigout', 'unit' => 'Tablet', 'price' => 1900, 'stock' => 280],
            ['code' => 'OBT-023', 'name' => 'Natrium Diklofenak 50 mg', 'category' => 'NSAID', 'unit' => 'Tablet', 'price' => 2400, 'stock' => 230],
            ['code' => 'OBT-024', 'name' => 'Domperidone 10 mg', 'category' => 'Antiemetik', 'unit' => 'Tablet', 'price' => 2700, 'stock' => 195],
            ['code' => 'OBT-025', 'name' => 'Sukralfat Suspensi 500mg/5ml (100 ml)', 'category' => 'Gastrointestinal', 'unit' => 'Botol', 'price' => 32000, 'stock' => 24],
            ['code' => 'OBT-026', 'name' => 'Azithromycin 500 mg', 'category' => 'Antibiotik', 'unit' => 'Kaplet', 'price' => 9500, 'stock' => 18],
            ['code' => 'OBT-027', 'name' => 'Ciprofloxacin 500 mg', 'category' => 'Antibiotik', 'unit' => 'Tablet', 'price' => 3400, 'stock' => 170],
            ['code' => 'OBT-028', 'name' => 'Paracetamol Sirup Anak 120mg/5ml (60 ml)', 'category' => 'Analgesik / Antipiretik', 'unit' => 'Botol', 'price' => 16500, 'stock' => 110],
            ['code' => 'OBT-029', 'name' => 'Zinc Sulfate 20 mg Dispersible', 'category' => 'Terapi Diare Anak', 'unit' => 'Tablet', 'price' => 2200, 'stock' => 220],
            ['code' => 'OBT-030', 'name' => 'Betahistine Mesilate 6 mg', 'category' => 'Antivertigo', 'unit' => 'Tablet', 'price' => 3600, 'stock' => 22],
        ];

        foreach ($medicinesData as $med) {
            Medicine::updateOrCreate(
                ['code' => $med['code']],
                $med + ['is_active' => true]
            );
        }
    }
}
