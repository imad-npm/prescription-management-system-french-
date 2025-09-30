<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    PatientController,
    ConsultationController,
    OrdonnanceController,
    ConsultationOrdonnanceController,
    OrdonnanceMedicamentController,
    MedicamentController,
    OrdonnanceTemplateController,
    OrdonnanceTemplateMedicamentController,
    DashboardController,
    DoctorController
};

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Tableau de bord
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Patients
Route::resource('patients', PatientController::class);
Route::get('patients/{patient}/history', [PatientController::class, 'history'])->name('patients.history');

// Consultations (accessibles à plat + liées à un patient si besoin)
Route::resource('consultations', ConsultationController::class);

// Ordonnances liées à une consultation (création)
Route::get('consultations/{consultation}/ordonnances/create', [ConsultationOrdonnanceController::class, 'create'])
    ->name('consultations.ordonnances.create');
Route::post('consultations/{consultation}/ordonnances', [ConsultationOrdonnanceController::class, 'store'])
    ->name('consultations.ordonnances.store');

// Ordonnances accessibles directement (lecture, édition, suppression)
Route::resource('ordonnances', OrdonnanceController::class)->except(['create', 'store']);
Route::get('ordonnances/{ordonnance}/download-pdf', [OrdonnanceController::class, 'downloadPdf'])
    ->name('ordonnances.downloadPdf');

// Médicaments disponibles globalement
Route::resource('medicaments', MedicamentController::class);

// Médicaments associés à une ordonnance (pivot)
Route::resource('ordonnances.medicaments', OrdonnanceMedicamentController::class)->except(['show']);

// Modèles d’ordonnance
Route::resource('ordonnance-templates', OrdonnanceTemplateController::class);
Route::get('ordonnance-templates/{ordonnance_template}/data', [OrdonnanceTemplateController::class, 'data'])
    ->name('ordonnance-templates.data');

// Médicaments associés à un modèle d’ordonnance (pivot)
Route::resource('ordonnance-templates.medicaments', OrdonnanceTemplateMedicamentController::class)->except(['show']);

// Profil du docteur
Route::get('doctor', [DoctorController::class, 'edit'])->name('doctor.edit');
Route::put('doctor', [DoctorController::class, 'update'])->name('doctor.update');

// ⚠️ Pour tests/debug uniquement → à retirer en prod
Route::post('/components/render', function (Illuminate\Http\Request $request) {
    $component = str_replace(['.', '/'], '', $request->input('component')); // sanitize
    $data = $request->input('data', []);

    if (isset($data['medicaments']) && is_array($data['medicaments'])) {
        $data['medicaments'] = collect($data['medicaments']);
    }

    return view('components.' . $component, $data)->render();
})->name('components.render');
