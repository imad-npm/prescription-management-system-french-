<?php

namespace App\Http\Controllers;

use App\Models\Ordonnance;
use App\Models\Medicament;
use App\Models\OrdonnanceMedicament;
use Illuminate\Http\Request;
use App\Http\Requests\StoreOrdonnanceMedicamentRequest;
use App\Http\Requests\UpdateOrdonnanceMedicamentRequest;

class OrdonnanceMedicamentController extends Controller
{
    /**
     * Show the form for creating a new medicament for a given ordonnance.
     */
    public function create(Ordonnance $ordonnance)
    {
        return view('ordonnances.medicaments.create', compact('ordonnance'));
    }

    /**
     * Display a listing of medicaments for a given ordonnance.
     */
    public function index(Ordonnance $ordonnance)
    {
        $ordonnance->load('medicaments'); // Load medicaments and their pivot data
        $ordonnance->load('consultation.patient'); // Load consultation and patient for view
        return view('ordonnances.medicaments.index', compact('ordonnance'));
    }

    /**
     * Store a newly attached medicament for a given ordonnance.
     */
    public function store(StoreOrdonnanceMedicamentRequest $request, Ordonnance $ordonnance)
    {
        $validated = $request->validated();

        $ordonnance->medicaments()->attach($validated['medicament_id'], [
            'posologie' => $validated['posologie'] ?? null,
            'duree' => $validated['duree'] ?? null,
            'instructions' => $validated['instructions'] ?? null,
            'quantite' => $validated['quantite'] ?? null,
        ]);

        $medicament = Medicament::find($validated['medicament_id']);

        return redirect()->route('ordonnances.medicaments.index', $ordonnance)->with('success', 'Medicament added to ordonnance successfully.');
    }

    /**
     * Show the form for editing the specified attached medicament for a given ordonnance.
     */
    public function edit(Ordonnance $ordonnance, Medicament $medicament)
    {
        // Ensure the medicament is attached to this ordonnance
        if (!$ordonnance->medicaments->contains($medicament->id)) {
            abort(404);
        }
        $medicament->pivot = $ordonnance->medicaments()->where('medicament_id', $medicament->id)->first()->pivot;
        return view('ordonnances.medicaments.edit', compact('ordonnance', 'medicament'));
    }

    /**
     * Update the specified attached medicament for a given ordonnance.
     */
    public function update(UpdateOrdonnanceMedicamentRequest $request, Ordonnance $ordonnance, Medicament $medicament)
    {
        $validated = $request->validated();

        $ordonnance->medicaments()->updateExistingPivot($medicament->id, [
            'posologie' => $validated['posologie'] ?? null,
            'duree' => $validated['duree'] ?? null,
            'instructions' => $validated['instructions'] ?? null,
            'quantite' => $validated['quantite'] ?? null,
        ]);

        return redirect()->route('ordonnances.medicaments.index', $ordonnance)->with('success', 'Medicament updated on ordonnance successfully.');
    }

    /**
     * Remove the specified attached medicament from a given ordonnance.
     */
    public function destroy(Ordonnance $ordonnance, Medicament $medicament)
    {
        $ordonnance->medicaments()->detach($medicament->id);

        return redirect()->route('ordonnances.medicaments.index', $ordonnance)->with('success', 'Medicament removed from ordonnance successfully.');
    }
}