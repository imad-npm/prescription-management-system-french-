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
        $medicaments = \App\Models\Medicament::all();
        $templates = OrdonnanceTemplate::all();
        return view('ordonnances.create', compact('consultation', 'medicaments', 'templates'));
    }

    public function store(StoreOrdonnanceRequest $request, Consultation $consultation)
    {
        $ordonnance = $consultation->ordonnances()->create($request->validated());

        if ($request->has('medicaments')) {
            $medicamentsToAttach = [];
            foreach ($request->input('medicaments') as $medicamentData) {
                if (isset($medicamentData['id'])) {
                    $medicamentsToAttach[$medicamentData['id']] = [
                        'posologie' => $medicamentData['posologie'] ?? null,
                        'duree' => $medicamentData['duree'] ?? null,
                        'instructions' => $medicamentData['instructions'] ?? null,
                        'quantite' => $medicamentData['quantite'] ?? null,
                    ];
                }
            }
            $ordonnance->medicaments()->attach($medicamentsToAttach);
        }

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
        $ordonnance->load('medicaments'); // Load existing medicaments for the ordonnance
        $allMedicaments = \App\Models\Medicament::all(); // All available medicaments

        return view('ordonnances.edit-medicaments', compact('consultation', 'ordonnance', 'allMedicaments'));
    }

    public function updateMedicaments(Request $request, Consultation $consultation, Ordonnance $ordonnance)
    {
        $request->validate([
            'medicaments' => 'nullable|array',
            'medicaments.*.id' => 'required|exists:medicaments,id',
            'medicaments.*.posologie' => 'nullable|string|max:255',
            'medicaments.*.duree' => 'nullable|string|max:255',
            'medicaments.*.instructions' => 'nullable|string',
            'medicaments.*.quantite' => 'nullable|string|max:255',
        ]);

        $medicamentsToSync = [];
        if ($request->has('medicaments')) {
            foreach ($request->input('medicaments') as $medicamentData) {
                $medicamentsToSync[$medicamentData['id']] = [
                    'posologie' => $medicamentData['posologie'] ?? null,
                    'duree' => $medicamentData['duree'] ?? null,
                    'instructions' => $medicamentData['instructions'] ?? null,
                    'quantite' => $medicamentData['quantite'] ?? null,
                ];
            }
        }

        $ordonnance->medicaments()->sync($medicamentsToSync);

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
