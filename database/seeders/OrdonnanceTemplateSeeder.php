<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\OrdonnanceTemplate;

class OrdonnanceTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        OrdonnanceTemplate::factory(5)->create();
    }
}
