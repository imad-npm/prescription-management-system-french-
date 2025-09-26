<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Medicament;

class MedicamentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Medicament::create([
            'nom' => 'Paracétamol',
            'dosage' => '500mg',
            'forme' => 'Comprimé',
            'description' => 'Analgésique et antipyrétique',
        ]);

        Medicament::create([
            'nom' => 'Ibuprofène',
            'dosage' => '200mg',
            'forme' => 'Comprimé',
            'description' => 'Anti-inflammatoire non stéroïdien',
        ]);

        Medicament::create([
            'nom' => 'Amoxicilline',
            'dosage' => '500mg',
            'forme' => 'Gélule',
            'description' => 'Antibiotique de la famille des pénicillines',
        ]);

        Medicament::create([
            'nom' => 'Oméprazole',
            'dosage' => '20mg',
            'forme' => 'Gélule gastro-résistante',
            'description' => 'Inhibiteur de la pompe à protons',
        ]);

        Medicament::create([
            'nom' => 'Loratadine',
            'dosage' => '10mg',
            'forme' => 'Comprimé',
            'description' => 'Antihistaminique',
        ]);
    }
}
