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
        $validatedData = $request->validated();
        $ordonnance = $this->ordonnanceService->createOrdonnance($consultation, $validatedData);

        if (isset($validatedData['ordonnance_template_id']) && $validatedData['ordonnance_template_id']) {
            $template = OrdonnanceTemplate::findOrFail($validatedData['ordonnance_template_id']);
            $this->ordonnanceService->applyTemplate($ordonnance, $template);
        }

        return redirect()->route('ordonnances.show', $ordonnance)->with('success', 'Ordonnance créée avec succès.');
    }
}
