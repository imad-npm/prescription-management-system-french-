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

    public function show(Ordonnance $ordonnance)
    {
        $ordonnance->load(['consultation.patient', 'medicaments']);
        $consultation = $ordonnance->consultation;
        return view('ordonnances.show', compact('consultation', 'ordonnance'));
    }

    public function edit(Ordonnance $ordonnance)
    {
        $ordonnance->load('consultation.patient');
        $consultation = $ordonnance->consultation;
        return view('ordonnances.edit', compact('consultation', 'ordonnance'));
    }

    public function update(UpdateOrdonnanceRequest $request, Ordonnance $ordonnance)
    {
        $consultation = $ordonnance->consultation;
        $ordonnance->update($request->validated());

        return redirect()->route('consultations.ordonnances.show', [$consultation, $ordonnance])->with('success', 'Ordonnance mise à jour avec succès.');
    }

    public function destroy(Ordonnance $ordonnance)
    {
        $patient = $ordonnance->consultation->patient; // Get patient before deleting consultation
        $ordonnance->delete();

        return redirect()->route('patients.show', $patient)->with('success', 'Ordonnance supprimée avec succès.');
    }

    public function downloadPdf(Ordonnance $ordonnance)
    {
        $ordonnance->load(['consultation.patient', 'medicaments']); // Ensure all data is loaded
        $consultation = $ordonnance->consultation; // Get consultation from ordonnance
        $doctor = User::first();
        $pdf = Pdf::loadView('ordonnances.pdf', compact('consultation', 'ordonnance', 'doctor'));
        return $pdf->download('ordonnance-' . $ordonnance->id . '.pdf');
    }
}
