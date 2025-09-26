<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ordonnance;
use App\Models\Medicament;
use App\Models\OrdonnanceMedicament;

class OrdonnanceMedicamentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Ordonnance::all()->each(function ($ordonnance) {
            $medicaments = Medicament::inRandomOrder()->limit(rand(1, 3))->get(); // 1 to 3 random medicaments

            foreach ($medicaments as $medicament) {
                OrdonnanceMedicament::create([
                    'ordonnance_id' => $ordonnance->id,
                    'medicament_id' => $medicament->id,
                    'posologie' => '1 comprimé matin et soir',
                    'duree' => '7 jours',
                    'instructions' => 'À prendre avec un grand verre d\'eau',
                    'quantite' => rand(1, 3),
                ]);
            }
        });
    }
}
