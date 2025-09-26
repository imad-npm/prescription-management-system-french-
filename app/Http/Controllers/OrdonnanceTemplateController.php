<?php

namespace App\Http\Controllers;

use App\Models\Medicament;
use App\Models\OrdonnanceTemplate;
use Illuminate\Http\Request;

class OrdonnanceTemplateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $templates = OrdonnanceTemplate::latest()->paginate(20);
        return view('ordonnance-templates.index', compact('templates'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $medicaments = Medicament::orderBy('nom')->get();
        return view('ordonnance-templates.create', compact('medicaments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'medicaments' => 'sometimes|array',
            'medicaments.*.id' => 'required|exists:medicaments,id',
            'medicaments.*.posologie' => 'nullable|string|max:255',
            'medicaments.*.duree' => 'nullable|string|max:255',
            'medicaments.*.instructions' => 'nullable|string',
            'medicaments.*.quantite' => 'nullable|string|max:255',
        ]);

        $template = OrdonnanceTemplate::create($request->only('name', 'description'));

        if ($request->has('medicaments')) {
            $medicamentsData = [];
            foreach ($request->medicaments as $medicament) {
                $medicamentsData[$medicament['id']] = [
                    'posologie' => $medicament['posologie'],
                    'duree' => $medicament['duree'],
                    'instructions' => $medicament['instructions'],
                    'quantite' => $medicament['quantite'],
                ];
            }
            $template->medicaments()->sync($medicamentsData);
        }

        return redirect()->route('ordonnance-templates.index')->with('success', 'Modèle d\'ordonnance créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function data(OrdonnanceTemplate $ordonnanceTemplate)
    {
        return response()->json($ordonnanceTemplate->medicaments);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(OrdonnanceTemplate $ordonnanceTemplate)
    {
        $medicaments = Medicament::orderBy('nom')->get();
        return view('ordonnance-templates.edit', [
            'template' => $ordonnanceTemplate,
            'medicaments' => $medicaments,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, OrdonnanceTemplate $ordonnanceTemplate)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'medicaments' => 'sometimes|array',
            'medicaments.*.id' => 'required|exists:medicaments,id',
            'medicaments.*.posologie' => 'nullable|string|max:255',
            'medicaments.*.duree' => 'nullable|string|max:255',
            'medicaments.*.instructions' => 'nullable|string',
            'medicaments.*.quantite' => 'nullable|string|max:255',
        ]);

        $ordonnanceTemplate->update($request->only('name', 'description'));

        $medicamentsData = [];
        if ($request->has('medicaments')) {
            foreach ($request->medicaments as $medicament) {
                $medicamentsData[$medicament['id']] = [
                    'posologie' => $medicament['posologie'],
                    'duree' => $medicament['duree'],
                    'instructions' => $medicament['instructions'],
                    'quantite' => $medicament['quantite'],
                ];
            }
        }
        $ordonnanceTemplate->medicaments()->sync($medicamentsData);

        return redirect()->route('ordonnance-templates.index')->with('success', 'Modèle d\'ordonnance mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(OrdonnanceTemplate $ordonnanceTemplate)
    {
        $ordonnanceTemplate->delete();
        return redirect()->route('ordonnance-templates.index')->with('success', 'Modèle d\'ordonnance supprimé avec succès.');
    }
}
