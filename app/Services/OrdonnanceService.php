<?php

namespace App\Services;

use App\Models\Consultation;
use App\Models\Ordonnance;
use App\Models\OrdonnanceTemplate;
use Illuminate\Support\Arr;

class OrdonnanceService
{
    public function createOrdonnance(Consultation $consultation, array $ordonnanceData): Ordonnance
    {
        $ordonnance = $consultation->ordonnances()->create($ordonnanceData);
        return $ordonnance;
    }

    public function applyTemplate(Ordonnance $ordonnance, OrdonnanceTemplate $template): void
    {
        $medicamentsToSync = [];
        foreach ($template->medicaments as $medicament) {
            $medicamentsToSync[$medicament->id] = [
                'posologie' => $medicament->pivot->posologie,
                'duree' => $medicament->pivot->duree,
                'instructions' => $medicament->pivot->instructions,
                'quantite' => $medicament->pivot->quantite,
            ];
        }
        $ordonnance->medicaments()->syncWithoutDetaching($medicamentsToSync);
    }
}
