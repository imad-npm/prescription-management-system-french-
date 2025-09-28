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
use App\Services\OrdonnanceService;

class OrdonnanceController extends Controller
{
    protected $ordonnanceService;

    public function __construct(OrdonnanceService $ordonnanceService)
    {
        $this->ordonnanceService = $ordonnanceService;
    }

    public function index(Request $request)
    {
        $ordonnances = Ordonnance::with('consultation.patient', 'medicaments')
            ->search($request->input('search'))
            ->latest()
            ->paginate(10);
        return view('ordonnances.index', compact('ordonnances'));
    }

    public function create(Consultation $consultation)
    {
        $templates = OrdonnanceTemplate::all();
        return view('ordonnances.create', compact('consultation', 'templates'));
    }

    public function store(StoreOrdonnanceRequest $request, Consultation $consultation)
    {
        $ordonnance = $this->ordonnanceService->createOrdonnance($consultation, $request->validated());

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

    public function downloadPdf(Consultation $consultation, Ordonnance $ordonnance)
    {
        $ordonnance->load(['consultation.patient', 'medicaments']); // Ensure all data is loaded
        $doctor = User::first();
        $pdf = Pdf::loadView('ordonnances.pdf', compact('consultation', 'ordonnance', 'doctor'));
        return $pdf->download('ordonnance-' . $ordonnance->id . '.pdf');
    }
}