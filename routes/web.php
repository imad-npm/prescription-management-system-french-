<?php

use App\Http\Controllers\PatientController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\MedicamentController;
use App\Http\Controllers\OrdonnanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\OrdonnanceTemplateController;
use App\Http\Controllers\OrdonnanceMedicamentController;
use Illuminate\Support\Facades\Route;
use App\Models\Consultation;
use Carbon\Carbon;
use App\Models\Patient;
use Illuminate\Http\Request;

Route::get('/', [DashboardController::class, 'index']);

Route::resource('patients', PatientController::class);
Route::get('patients/{patient}/history', [PatientController::class, 'history'])->name('patients.history');

Route::resource('consultations', ConsultationController::class);



Route::resource('medicaments', MedicamentController::class);

Route::resource('ordonnance-templates', OrdonnanceTemplateController::class);
Route::get('ordonnance-templates/{ordonnance_template}/data', [OrdonnanceTemplateController::class, 'data'])->name('ordonnance-templates.data');


Route::resource('ordonnances', OrdonnanceController::class); // Now a full resource
Route::resource('consultations.ordonnances', OrdonnanceController::class);
Route::get('consultations/{consultation}/ordonnances/{ordonnance}/edit-medicaments', [OrdonnanceController::class, 'editMedicaments'])->name('consultations.ordonnances.editMedicaments');
Route::put('consultations/{consultation}/ordonnances/{ordonnance}/update-medicaments', [OrdonnanceController::class, 'updateMedicaments'])->name('consultations.ordonnances.updateMedicaments');
Route::get('consultations/{consultation}/ordonnances/{ordonnance}/edit-medicaments', [OrdonnanceController::class, 'editMedicaments'])->name('consultations.ordonnances.editMedicaments');
Route::put('consultations/{consultation}/ordonnances/{ordonnance}/update-medicaments', [OrdonnanceController::class, 'updateMedicaments'])->name('consultations.ordonnances.updateMedicaments');
Route::get('consultations/{consultation}/ordonnances/{ordonnance}/download-pdf', [OrdonnanceController::class, 'downloadPdf'])->name('consultations.ordonnances.downloadPdf');



Route::get('doctor', [DoctorController::class, 'edit'])->name('doctor.edit');
Route::put('doctor', [DoctorController::class, 'update'])->name('doctor.update');

Route::post('/components/render', function (Illuminate\Http\Request $request) {
    $component = $request->input('component');
    $data = $request->input('data', []);

    // Ensure the component name is safe to prevent directory traversal
    $component = str_replace(['.', '/'], '', $component);

    // Convert medicaments array to a Laravel Collection if present
    if (isset($data['medicaments']) && is_array($data['medicaments'])) {
        $data['medicaments'] = collect($data['medicaments']);
    }

    // Render the component. Assuming components are in 'resources/views/components/'
    // and named like 'medicament-form-row.blade.php'
    return view('components.' . $component, $data)->render();
})->name('components.render');