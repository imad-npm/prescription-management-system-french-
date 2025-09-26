<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Patient;
use App\Models\Consultation;

class ConsultationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Patient::all()->each(function ($patient) {
            Consultation::factory(rand(1, 3))->create([
                'patient_id' => $patient->id,
            ]);
        });
    }
}
