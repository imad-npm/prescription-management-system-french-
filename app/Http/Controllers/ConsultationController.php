<?php

namespace App\Http\Controllers;

use App\Models\OrdonnanceTemplate;
use App\Models\Patient;
use App\Models\Consultation;
use App\Http\Requests\StoreConsultationRequest;
use App\Http\Requests\UpdateConsultationRequest;
use App\Models\User;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    public function index(Request $request)
    {
        $query = Consultation::with('patient');

        // Date range search
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        if ($startDate && $endDate) {
            $query->whereBetween('date_consultation', [$startDate, $endDate]);
        } elseif ($startDate) {
            $query->whereDate('date_consultation', '>=', $startDate);
        } elseif ($endDate) {
            $query->whereDate('date_consultation', '<=', $endDate);
        }


        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                // Search by motif
                $q->where('motif', 'like', '%' . $search . '%');

                // Search by patient name
                $q->orWhereHas('patient', function ($patientQuery) use ($search) {
                    $patientQuery->where('nom', 'like', '%' . $search . '%')
                                 ->orWhere('prenom', 'like', '%' . $search . '%');
                });
            });
        }

        $consultations = $query->latest()->paginate(10);

        return view('consultations.index', compact('consultations'));
    }

    public function create()
    {
        $patients = Patient::all(); // Fetch all patients
        $doctor = User::first();
        $defaultPrice = $doctor ? $doctor->prix_consultation : 0;
        return view('consultations.create', compact('patients', 'defaultPrice'));
    }

    public function store(StoreConsultationRequest $request)
    {
        $validatedData = $request->validated();
        $consultation = Consultation::create($validatedData); // Create consultation with patient_id from validated data

        return redirect()->route('consultations.show', $consultation)->with('success', 'Consultation ajoutée avec succès.');
    }

    public function show(Consultation $consultation)
    {
        $consultation->load(['patient', 'ordonnances' => fn ($query) => $query->latest()]);
        $medicaments = \App\Models\Medicament::all();
        return view('consultations.show', compact('consultation', 'medicaments'));
    }

    public function edit(Consultation $consultation)
    {
        $consultation->load(['patient', 'ordonnances.medicaments']); // Load ordonnances and their medicaments
        $allMedicaments = \App\Models\Medicament::all(); // All available medicaments
        $templates = OrdonnanceTemplate::all(); // All available ordonnance templates

        return view('consultations.edit', compact('consultation', 'allMedicaments', 'templates'));
    }

    public function update(UpdateConsultationRequest $request, Consultation $consultation)
    {
        // 1. Update Consultation details
        $consultation->update($request->validated());

        // 2. Handle Ordonnances
        $submittedOrdonnanceIds = collect($request->input('ordonnances', []))->pluck('id')->filter()->all();
        $existingOrdonnanceIds = $consultation->ordonnances->pluck('id')->all();

        // Ordonnances to delete
        $ordonnancesToDelete = array_diff($existingOrdonnanceIds, $submittedOrdonnanceIds);
        if (!empty($ordonnancesToDelete)) {
            $consultation->ordonnances()->whereIn('id', $ordonnancesToDelete)->delete();
        }

        foreach ($request->input('ordonnances', []) as $ordonnanceData) {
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
                    $ordonnance->update($ordonnanceData);
                    $ordonnance->medicaments()->sync($medicamentsToSync);
                }
            } else {
                // Create new ordonnance
                $ordonnance = $consultation->ordonnances()->create($ordonnanceData);
                $ordonnance->medicaments()->attach($medicamentsToSync);
            }
        }

        return redirect()->route('consultations.show', $consultation)->with('success', 'Consultation mise à jour avec succès.');
    }

    public function destroy(Consultation $consultation)
    {
        $patient = $consultation->patient; // Get patient before deleting consultation
        $consultation->delete();

        return redirect()->route('patients.show', $patient)->with('success', 'Consultation supprimée avec succès.');
    }
}