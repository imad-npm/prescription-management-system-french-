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
        // Forget session only if not coming from a back() redirect with input
        if (!session()->has('_old_input')) {
            session()->forget('template_medicaments');
        }
        $medicaments = Medicament::orderBy('nom')->get();
        return view('ordonnance-templates.create', compact('medicaments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Action: Add a medicament to the session
        if ($request->has('add_medicament')) {
            $validated = $request->validate([
                'medicament_id' => 'required|exists:medicaments,id',
                'posologie' => 'nullable|string|max:255',
                'duree' => 'nullable|string|max:255',
                'instructions' => 'nullable|string',
                'quantite' => 'nullable|string|max:255',
            ]);

            $medicament = Medicament::find($validated['medicament_id']);
            $templateMedicaments = session()->get('template_medicaments', []);

            $templateMedicaments[$medicament->id] = [
                'id' => $medicament->id,
                'nom' => $medicament->nom,
                'posologie' => $validated['posologie'],
                'duree' => $validated['duree'],
                'instructions' => $validated['instructions'],
                'quantite' => $validated['quantite'],
            ];

            session()->put('template_medicaments', $templateMedicaments);

            return back()->withInput($request->except(['medicament_id', 'posologie', 'duree', 'instructions', 'quantite']));
        }

        // Action: Remove a medicament from the session
        if ($request->has('remove_medicament')) {
            $medicamentIdToRemove = $request->input('remove_medicament');
            $templateMedicaments = session()->get('template_medicaments', []);
            
            unset($templateMedicaments[$medicamentIdToRemove]);
            
            session()->put('template_medicaments', $templateMedicaments);
            
            return back()->withInput();
        }

        // Default Action: Create the final template
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $template = OrdonnanceTemplate::create($validatedData);

        $medicamentsToAttach = [];
        foreach (session('template_medicaments', []) as $medicamentData) {
            $medicamentsToAttach[$medicamentData['id']] = [
                'posologie' => $medicamentData['posologie'],
                'duree' => $medicamentData['duree'],
                'instructions' => $medicamentData['instructions'],
                'quantite' => $medicamentData['quantite'],
            ];
        }

        if (!empty($medicamentsToAttach)) {
            $template->medicaments()->attach($medicamentsToAttach);
        }

        session()->forget('template_medicaments');

        return redirect()->route('ordonnance-templates.index')->with('success', 'Modèle d\'ordonnance créé avec succès.');
    }

    /**
     * Display the specified resource.
     */


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(OrdonnanceTemplate $ordonnanceTemplate)
    {
        $sessionKey = 'template_edit_' . $ordonnanceTemplate->id;

        // On first load, populate session with existing medicaments
        if (!session()->has('_old_input')) {
            $medicamentsInTemplate = [];
            foreach ($ordonnanceTemplate->medicaments as $medicament) {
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

        $medicaments = Medicament::orderBy('nom')->get();
        return view('ordonnance-templates.edit', [
            'template' => $ordonnanceTemplate,
            'medicaments' => $medicaments,
            'sessionKey' => $sessionKey,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, OrdonnanceTemplate $ordonnanceTemplate)
    {
        $sessionKey = 'template_edit_' . $ordonnanceTemplate->id;

        // Action: Add a medicament to the session
        if ($request->has('add_medicament')) {
            $validated = $request->validate([
                'medicament_id' => 'required|exists:medicaments,id',
                'posologie' => 'nullable|string|max:255',
                'duree' => 'nullable|string|max:255',
                'instructions' => 'nullable|string',
                'quantite' => 'nullable|string|max:255',
            ]);

            $medicament = Medicament::find($validated['medicament_id']);
            $sessionMedicaments = session()->get($sessionKey, []);

            $sessionMedicaments[$medicament->id] = [
                'id' => $medicament->id,
                'nom' => $medicament->nom,
                'posologie' => $validated['posologie'],
                'duree' => $validated['duree'],
                'instructions' => $validated['instructions'],
                'quantite' => $validated['quantite'],
            ];

            session()->put($sessionKey, $sessionMedicaments);

            return back()->withInput();
        }

        // Action: Remove a medicament from the session
        if ($request->has('remove_medicament')) {
            $medicamentIdToRemove = $request->input('remove_medicament');
            $sessionMedicaments = session()->get($sessionKey, []);
            
            unset($sessionMedicaments[$medicamentIdToRemove]);
            
            session()->put($sessionKey, $sessionMedicaments);
            
            return back()->withInput();
        }

        // Default Action: Update the final template
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $ordonnanceTemplate->update($validatedData);

        $medicamentsToSync = [];
        foreach (session($sessionKey, []) as $medicamentData) {
            $medicamentsToSync[$medicamentData['id']] = [
                'posologie' => $medicamentData['posologie'],
                'duree' => $medicamentData['duree'],
                'instructions' => $medicamentData['instructions'],
                'quantite' => $medicamentData['quantite'],
            ];
        }

        $ordonnanceTemplate->medicaments()->sync($medicamentsToSync);

        session()->forget($sessionKey);

        return redirect()->route('ordonnance-templates.index')->with('success', 'Modèle d\u0027ordonnance mis à jour avec succès.');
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
