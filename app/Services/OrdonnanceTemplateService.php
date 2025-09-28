<?php

namespace App\Services;

use App\Models\OrdonnanceTemplate;
use App\Models\Medicament;
use Illuminate\Support\Arr;

class OrdonnanceTemplateService
{
    public function createTemplateWithMedicaments(array $templateData, array $medicamentsData = []): OrdonnanceTemplate
    {
        $template = OrdonnanceTemplate::create(Arr::except($templateData, ['medicaments']));
        $this->syncMedicaments($template, $medicamentsData);
        return $template;
    }

    public function updateTemplateWithMedicaments(OrdonnanceTemplate $template, array $templateData, array $medicamentsData = []): OrdonnanceTemplate
    {
        $template->update(Arr::except($templateData, ['medicaments']));
        $this->syncMedicaments($template, $medicamentsData);
        return $template;
    }

    protected function syncMedicaments(OrdonnanceTemplate $template, array $medicamentsData): void
    {
        $medicamentsToSync = [];
        foreach ($medicamentsData as $medicamentData) {
            if (isset($medicamentData['id'])) {
                $medicamentsToSync[$medicamentData['id']] = [
                    'posologie' => $medicamentData['posologie'] ?? null,
                    'duree' => $medicamentData['duree'] ?? null,
                    'instructions' => $medicamentData['instructions'] ?? null,
                    'quantite' => $medicamentData['quantite'] ?? null,
                ];
            }
        }
        $template->medicaments()->sync($medicamentsToSync);
    }

    public function addMedicamentToSession(string $sessionKey, array $validatedMedicamentData): array
    {
        $medicament = Medicament::find($validatedMedicamentData['medicament_id']);
        $templateMedicaments = session()->get($sessionKey, []);

        $templateMedicaments[$medicament->id] = [
            'id' => $medicament->id,
            'nom' => $medicament->nom,
            'posologie' => $validatedMedicamentData['posologie'] ?? null,
            'duree' => $validatedMedicamentData['duree'] ?? null,
            'instructions' => $validatedMedicamentData['instructions'] ?? null,
            'quantite' => $validatedMedicamentData['quantite'] ?? null,
        ];

        session()->put($sessionKey, $templateMedicaments);
        return $templateMedicaments;
    }

    public function removeMedicamentFromSession(string $sessionKey, int $medicamentIdToRemove): array
    {
        $templateMedicaments = session()->get($sessionKey, []);
        unset($templateMedicaments[$medicamentIdToRemove]);
        session()->put($sessionKey, $templateMedicaments);
        return $templateMedicaments;
    }

    public function getMedicamentsFromSession(string $sessionKey): array
    {
        return session()->get($sessionKey, []);
    }

    public function clearSession(string $sessionKey): void
    {
        session()->forget($sessionKey);
    }

    public function populateSessionFromTemplate(string $sessionKey, OrdonnanceTemplate $template): void
    {
        $medicamentsInTemplate = [];
        foreach ($template->medicaments as $medicament) {
            $medicamentsInTemplate[$medicament->id] = [
                'id' => $medicament->id,
                'nom' => $medicament->nom,
                'posologie' => $medicament->pivot->posologie,
                'duree' => $medicament->pivot->duree,
                'instructions' => $medicament->pivot->instructions,
                'quantite' => $medicament->pivot->quantite,
            ];
        }
        session([$sessionKey => $medicamentsInTemplate]);
    }
}
