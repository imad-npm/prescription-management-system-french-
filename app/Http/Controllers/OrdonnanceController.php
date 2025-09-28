<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\Ordonnance;
use App\Models\OrdonnanceTemplate;
use App\Http\Requests\StoreOrdonnanceRequest;
use App\Http\Requests\UpdateOrdonnanceRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class OrdonnanceController extends Controller
{
    public function index(Request $request)
    {
        $query = Ordonnance::with('consultation.patient', 'medicaments');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                // Search by patient name
                $q->orWhereHas('consultation.patient', function ($patientQuery) use ($search) {
                    $patientQuery->where('nom', 'like', '%' . $search . '%')
                                 ->orWhere('prenom', 'like', '%' . $search . '%');
                });

                // Search by ordonnance date (assuming date format is YYYY-MM-DD)
                if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $search)) {
                    $q->orWhereDate('date_ordo', $search);
                }

                // Search by medicament name
                $q->orWhereHas('medicaments', function ($medicamentQuery) use ($search) {
                    $medicamentQuery->where('nom', 'like', '%' . $search . '%');
                });
            });
        }

        $ordonnances = $query->latest()->paginate(10);
        return view('ordonnances.index', compact('ordonnances'));
    }

    public function create(Consultation $consultation)
    {
        $sessionKey = 'ordonnance_creation_' . $consultation->id;

        // Forget session only if not coming from a back() redirect with input
        if (!session()->has('_old_input')) {
            session()->forget($sessionKey);
        }
        $medicaments = \App\Models\Medicament::orderBy('nom')->get();
        $templates = OrdonnanceTemplate::all();
        return view('ordonnances.create', compact('consultation', 'medicaments', 'templates', 'sessionKey'));
    }

    public function store(Request $request, Consultation $consultation)
    {
        $sessionKey = 'ordonnance_creation_' . $consultation->id;

        // Action: Add a medicament to the session
        if ($request->has('add_medicament')) {
            $validated = $request->validate([
                'medicament_id' => 'required|exists:medicaments,id',
                'posologie' => 'nullable|string|max:255',
                'duree' => 'nullable|string|max:255',
                'instructions' => 'nullable|string',
                'quantite' => 'nullable|string|max:255',
            ]);

            $medicament = \App\Models\Medicament::find($validated['medicament_id']);
            $ordonnanceMedicaments = session()->get($sessionKey, []);

            // Use medicament_id as key to prevent duplicates and allow easy removal
            $ordonnanceMedicaments[$medicament->id] = [
                'id' => $medicament->id,
                'nom' => $medicament->nom,
                'posologie' => $validated['posologie'],
                'duree' => $validated['duree'],
                'instructions' => $validated['instructions'],
                'quantite' => $validated['quantite'],
            ];

            session()->put($sessionKey, $ordonnanceMedicaments);

            // Redirect back, keeping the main form's old input but clearing the add-medicament form
            return back()->withInput($request->except(['medicament_id', 'posologie', 'duree', 'instructions', 'quantite']));
        }

        // Action: Remove a medicament from the session
        if ($request->has('remove_medicament')) {
            $medicamentIdToRemove = $request->input('remove_medicament');
            $ordonnanceMedicaments = session()->get($sessionKey, []);
            
            unset($ordonnanceMedicaments[$medicamentIdToRemove]);
            
            session()->put($sessionKey, $ordonnanceMedicaments);
            
            return back()->withInput();
        }

        // Default Action: Create the final ordonnance
        $validatedData = $request->validate([
            'date_ordo' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $ordonnance = $consultation->ordonnances()->create($validatedData);

        $medicamentsToAttach = [];
        foreach (session($sessionKey, []) as $medicamentData) {
            $medicamentsToAttach[$medicamentData['id']] = [
                'posologie' => $medicamentData['posologie'],
                'duree' => $medicamentData['duree'],
                'instructions' => $medicamentData['instructions'],
                'quantite' => $medicamentData['quantite'],
            ];
        }

        if (!empty($medicamentsToAttach)) {
            $ordonnance->medicaments()->attach($medicamentsToAttach);
        }

        session()->forget($sessionKey);

        return redirect()->route('consultations.ordonnances.show', [$consultation, $ordonnance])->with('success', 'Ordonnance créée avec succès.');
    }

    public function show(Consultation $consultation, Ordonnance $ordonnance)
    {
        $ordonnance->load(['consultation.patient', 'medicaments']);
        return view('ordonnances.show', compact('consultation', 'ordonnance'));
    }

    public function edit(Consultation $consultation, Ordonnance $ordonnance)
    {
        $ordonnance->load('consultation.patient');
        return view('ordonnances.edit', compact('consultation', 'ordonnance'));
    }

    public function update(UpdateOrdonnanceRequest $request, Consultation $consultation, Ordonnance $ordonnance)
    {
        $ordonnance->update($request->validated());

        return redirect()->route('consultations.ordonnances.show', [$consultation, $ordonnance])->with('success', 'Ordonnance mise à jour avec succès.');
    }

    public function destroy(Consultation $consultation, Ordonnance $ordonnance)
    {
        $ordonnance->delete();

        return redirect()->route('consultations.show', $consultation)->with('success', 'Ordonnance supprimée avec succès.');
    }

    public function editMedicaments(Consultation $consultation, Ordonnance $ordonnance)
    {
        $sessionKey = 'ordonnance_edit_' . $ordonnance->id;

        // On first load, populate session with existing medicaments
        if (!session()->has('_old_input')) {
            $medicamentsInOrdonnance = [];
            foreach ($ordonnance->medicaments as $medicament) {
                $medicamentsInOrdonnance[$medicament->id] = [
                    'id' => $medicament->id,
                    'nom' => $medicament->nom,
                    'posologie' => $medicament->pivot->posologie,
                    'duree' => $medicament->pivot->duree,
                    'instructions' => $medicament->pivot->instructions,
                    'quantite' => $medicament->pivot->quantite,
                ];
            }
            session([$sessionKey => $medicamentsInOrdonnance]);
        }

        $allMedicaments = \App\Models\Medicament::orderBy('nom')->get();

        return view('ordonnances.edit-medicaments', compact('consultation', 'ordonnance', 'allMedicaments', 'sessionKey'));
    }

    public function updateMedicaments(Request $request, Consultation $consultation, Ordonnance $ordonnance)
    {
        $sessionKey = 'ordonnance_edit_' . $ordonnance->id;

        // Action: Add a medicament to the session
        if ($request->has('add_medicament')) {
            $validated = $request->validate([
                'medicament_id' => 'required|exists:medicaments,id',
                'posologie' => 'nullable|string|max:255',
                'duree' => 'nullable|string|max:255',
                'instructions' => 'nullable|string',
                'quantite' => 'nullable|string|max:255',
            ]);

            $medicament = \App\Models\Medicament::find($validated['medicament_id']);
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

        // Default Action: Update the final ordonnance medicaments
        $medicamentsToSync = [];
        foreach (session($sessionKey, []) as $medicamentData) {
            $medicamentsToSync[$medicamentData['id']] = [
                'posologie' => $medicamentData['posologie'],
                'duree' => $medicamentData['duree'],
                'instructions' => $medicamentData['instructions'],
                'quantite' => $medicamentData['quantite'],
            ];
        }

        $ordonnance->medicaments()->sync($medicamentsToSync);

        session()->forget($sessionKey);

        return redirect()->route('consultations.ordonnances.show', [$consultation, $ordonnance])->with('success', 'Médicaments de l\'ordonnance mis à jour avec succès.');
    }

    public function downloadPdf(Consultation $consultation, Ordonnance $ordonnance)
    {
        $ordonnance->load(['consultation.patient', 'medicaments']); // Ensure all data is loaded
        $doctor = User::first();
        $pdf = Pdf::loadView('ordonnances.pdf', compact('consultation', 'ordonnance', 'doctor'));
        return $pdf->download('ordonnance-' . $ordonnance->id . '.pdf');
    }
}
