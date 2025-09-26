<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Consultation;
use App\Models\Ordonnance;

class OrdonnanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Consultation::all()->each(function ($consultation) {
            Ordonnance::factory(rand(0, 1))->create([
                'consultation_id' => $consultation->id,
            ]);
        });
    }
}
