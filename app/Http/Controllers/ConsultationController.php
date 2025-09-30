<?php

namespace App\Http\Controllers;

use App\Models\OrdonnanceTemplate;
use App\Models\Patient;
use App\Models\Consultation;
use App\Http\Requests\StoreConsultationRequest;
use App\Http\Requests\UpdateConsultationRequest;
use App\Models\User;
use Illuminate\Http\Request;
use App\Services\ConsultationService;

class ConsultationController extends Controller
{
    protected $consultationService;

    public function __construct(ConsultationService $consultationService)
    {
        $this->consultationService = $consultationService;
    }

    public function index(Request $request)
    {
        $consultations = Consultation::with('patient')
            ->dateRange($request->input('start_date'), $request->input('end_date'))
            ->search($request->input('search'))
            ->latest()
            ->paginate(10);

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
        $consultation = $this->consultationService->updateConsultation($consultation, $request->validated());

        return redirect()->route('consultations.show', $consultation)->with('success', 'Consultation mise à jour avec succès.');
    }

    public function destroy(Consultation $consultation)
    {
        $patient = $consultation->patient; // Get patient before deleting consultation
        $consultation->delete();

        return redirect()->route('patients.show', $patient)->with('success', 'Consultation supprimée avec succès.');
    }
}