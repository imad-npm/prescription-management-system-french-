<?php

namespace App\Services;

use App\Models\Consultation;
use App\Models\Ordonnance;
use Illuminate\Support\Arr;

class ConsultationService
{
    public function updateConsultation(Consultation $consultation, array $data): Consultation
    {
        // Update Consultation details
        $consultation->update(Arr::except($data, ['ordonnances']));

        // Handle Ordonnances
        if (isset($data['ordonnances'])) {
            $this->syncOrdonnances($consultation, $data['ordonnances']);
        }

        return $consultation;
    }

    protected function syncOrdonnances(Consultation $consultation, array $ordonnancesData): void
    {
        $submittedOrdonnanceIds = collect($ordonnancesData)->pluck('id')->filter()->all();
        $existingOrdonnanceIds = $consultation->ordonnances->pluck('id')->all();

        // Ordonnances to delete
        $ordonnancesToDelete = array_diff($existingOrdonnanceIds, $submittedOrdonnanceIds);
        if (!empty($ordonnancesToDelete)) {
            $consultation->ordonnances()->whereIn('id', $ordonnancesToDelete)->delete();
        }

        foreach ($ordonnancesData as $ordonnanceData) {
            $medicamentsToSync = [];
            if (isset($ordonnanceData['medicaments'])) {
                foreach ($ordonnanceData['medicaments'] as $medicamentData) {
                    if (isset($medicamentData['medicament_id'])) {
                        $medicamentsToSync[$medicamentData['medicament_id']] = [
                            'posologie' => $medicamentData['posologie'] ?? null,
                            'duree' => $medicamentData['duree'] ?? null,
                            'instructions' => $medicamentData['instructions'] ?? null,
                        ];
                    }
                }
            }

            if (isset($ordonnanceData['id'])) {
                // Update existing ordonnance
                $ordonnance = $consultation->ordonnances()->find($ordonnanceData['id']);
                if ($ordonnance) {
                    $ordonnance->update(Arr::except($ordonnanceData, ['medicaments']));
                    $ordonnance->medicaments()->sync($medicamentsToSync);
                }
            } else {
                // Create new ordonnance
                $ordonnance = $consultation->ordonnances()->create(Arr::except($ordonnanceData, ['medicaments']));
                $ordonnance->medicaments()->attach($medicamentsToSync);
            }
        }
    }
}
