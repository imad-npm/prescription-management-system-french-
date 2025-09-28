<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\OrdonnanceTemplate;
use App\Http\Requests\StoreOrdonnanceRequest;
use App\Services\OrdonnanceService;

class ConsultationOrdonnanceController extends Controller
{
    protected $ordonnanceService;

    public function __construct(OrdonnanceService $ordonnanceService)
    {
        $this->ordonnanceService = $ordonnanceService;
    }

    public function create(Consultation $consultation)
    {
        $templates = OrdonnanceTemplate::all();
        return view('ordonnances.create', compact('consultation', 'templates'));
    }

    public function store(StoreOrdonnanceRequest $request, Consultation $consultation)
    {
        $ordonnance = $this->ordonnanceService->createOrdonnance($consultation, $request->validated());

        return redirect()->route('ordonnances.show', $ordonnance)->with('success', 'Ordonnance créée avec succès.');
    }
}
