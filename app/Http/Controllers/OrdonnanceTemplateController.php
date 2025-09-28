<?php

namespace App\Http\Controllers;

use App\Models\Medicament;
use App\Models\OrdonnanceTemplate;
use Illuminate\Http\Request;
use App\Services\OrdonnanceTemplateService;
use App\Http\Requests\StoreOrdonnanceTemplateRequest;
use App\Http\Requests\UpdateOrdonnanceTemplateRequest;

class OrdonnanceTemplateController extends Controller
{
    protected $ordonnanceTemplateService;

    public function __construct(OrdonnanceTemplateService $ordonnanceTemplateService)
    {
        $this->ordonnanceTemplateService = $ordonnanceTemplateService;
    }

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
        return view('ordonnance-templates.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreOrdonnanceTemplateRequest $request)
    {
        $template = $this->ordonnanceTemplateService->createTemplate($request->validated());

        return redirect()->route('ordonnance-templates.show', $template)->with('success', 'Modèle d\'ordonnance créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(OrdonnanceTemplate $ordonnanceTemplate)
    {
        $ordonnanceTemplate->load('medicaments');
        return view('ordonnance-templates.show', compact('ordonnanceTemplate'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(OrdonnanceTemplate $ordonnanceTemplate)
    {
        return view('ordonnance-templates.edit', compact('ordonnanceTemplate'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateOrdonnanceTemplateRequest $request, OrdonnanceTemplate $ordonnanceTemplate)
    {
        $this->ordonnanceTemplateService->updateTemplate($ordonnanceTemplate, $request->validated());

        return redirect()->route('ordonnance-templates.show', $ordonnanceTemplate)->with('success', 'Modèle d\'ordonnance mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(OrdonnanceTemplate $ordonnanceTemplate)
    {
        $ordonnanceTemplate->delete();
        return redirect()->route('ordonnance-templates.index')->with('success', 'Modèle d\'ordonnance supprimé avec succès.');
    }

    // The 'data' method is a custom action, keep it as is for now
    public function data(OrdonnanceTemplate $ordonnanceTemplate)
    {
        $ordonnanceTemplate->load('medicaments');
        return response()->json($ordonnanceTemplate->medicaments);
    }
}