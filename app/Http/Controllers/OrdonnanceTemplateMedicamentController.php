<?php

namespace App\Http\Controllers;

use App\Models\OrdonnanceTemplate;
use App\Models\Medicament;
use App\Models\OrdonnanceTemplateMedicament;
use Illuminate\Http\Request;
use App\Http\Requests\StoreOrdonnanceMedicamentRequest;
use App\Http\Requests\UpdateOrdonnanceMedicamentRequest;

class OrdonnanceTemplateMedicamentController extends Controller
{
    /**
     * Display a listing of medicaments for a given ordonnance template.
     */
    public function index(OrdonnanceTemplate $ordonnanceTemplate)
    {
        $ordonnanceTemplate->load('medicaments');
        return view('ordonnance-templates.medicaments.index', compact('ordonnanceTemplate'));
    }

    /**
     * Show the form for creating a new medicament for a given ordonnance template.
     */
    public function create(OrdonnanceTemplate $ordonnanceTemplate)
    {
        $medicaments = Medicament::orderBy('nom')->get();
        return view('ordonnance-templates.medicaments.create', compact('ordonnanceTemplate', 'medicaments'));
    }

    /**
     * Store a newly attached medicament for a given ordonnance template.
     */
    public function store(StoreOrdonnanceMedicamentRequest $request, OrdonnanceTemplate $ordonnanceTemplate)
    {
        $validated = $request->validated();

        // Check if medicament is already attached to the template
        if ($ordonnanceTemplate->medicaments()->where('medicament_id', $validated['medicament_id'])->exists()) {
            return redirect()->back()->withErrors(['medicament_id' => 'Ce médicament est déjà associé à ce modèle d\'ordonnance.'])->withInput();
        }

        $ordonnanceTemplate->medicaments()->attach($validated['medicament_id'], [
            'posologie' => $validated['posologie'] ?? null,
            'duree' => $validated['duree'] ?? null,
            'instructions' => $validated['instructions'] ?? null,
            'quantite' => $validated['quantite'] ?? null,
        ]);

        return redirect()->route('ordonnance-templates.medicaments.index', $ordonnanceTemplate)->with('success', 'Medicament added to template successfully.');
    }

    /**
     * Show the form for editing the specified attached medicament for a given ordonnance template.
     */
    public function edit(OrdonnanceTemplate $ordonnanceTemplate, Medicament $medicament)
    {
        // Ensure the medicament is attached to this template
        if (!$ordonnanceTemplate->medicaments->contains($medicament->id)) {
            abort(404);
        }
        $medicament->pivot = $ordonnanceTemplate->medicaments()->where('medicament_id', $medicament->id)->first()->pivot;
        return view('ordonnance-templates.medicaments.edit', compact('ordonnanceTemplate', 'medicament'));
    }

    /**
     * Update the specified attached medicament for a given ordonnance template.
     */
    public function update(UpdateOrdonnanceMedicamentRequest $request, OrdonnanceTemplate $ordonnanceTemplate, Medicament $medicament)
    {
        $validated = $request->validated();

        $ordonnanceTemplate->medicaments()->updateExistingPivot($medicament->id, [
            'posologie' => $validated['posologie'] ?? null,
            'duree' => $validated['duree'] ?? null,
            'instructions' => $validated['instructions'] ?? null,
            'quantite' => $validated['quantite'] ?? null,
        ]);

        return redirect()->route('ordonnance-templates.medicaments.index', $ordonnanceTemplate)->with('success', 'Medicament updated on template successfully.');
    }

    /**
     * Remove the specified attached medicament from a given ordonnance template.
     */
    public function destroy(OrdonnanceTemplate $ordonnanceTemplate, Medicament $medicament)
    {
        $ordonnanceTemplate->medicaments()->detach($medicament->id);

        return redirect()->route('ordonnance-templates.medicaments.index', $ordonnanceTemplate)->with('success', 'Medicament removed from template successfully.');
    }
}
