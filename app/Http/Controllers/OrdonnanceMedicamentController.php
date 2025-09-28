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
     * Display a listing of medicaments for a given ordonnance.
     */
    public function index(Ordonnance $ordonnance)
    {
        $ordonnance->load('medicaments');
        return response()->json($ordonnance->medicaments);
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

        return response()->json(['message' => 'Medicament added to ordonnance successfully.', 'medicament' => $medicament->load('pivot')], 201);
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

        return response()->json(['message' => 'Medicament updated on ordonnance successfully.'], 200);
    }

    /**
     * Remove the specified attached medicament from a given ordonnance.
     */
    public function destroy(Ordonnance $ordonnance, Medicament $medicament)
    {
        $ordonnance->medicaments()->detach($medicament->id);

        return response()->json(['message' => 'Medicament removed from ordonnance successfully.'], 200);
    }
}
