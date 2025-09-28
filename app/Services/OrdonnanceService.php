<?php

namespace App\Services;

use App\Models\Consultation;
use App\Models\Ordonnance;
use Illuminate\Support\Arr;

class OrdonnanceService
{
    public function createOrdonnance(Consultation $consultation, array $ordonnanceData): Ordonnance
    {
        $ordonnance = $consultation->ordonnances()->create($ordonnanceData);
        return $ordonnance;
    }
}
