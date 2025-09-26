<?php

use App\Http\Controllers\PatientController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\MedicamentController;
use App\Http\Controllers\OrdonnanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\OrdonnanceTemplateController;
use Illuminate\Support\Facades\Route;
use App\Models\Consultation;
use Carbon\Carbon;
use App\Models\Patient;

Route::get('/', [DashboardController::class, 'index']);

Route::resource('patients', PatientController::class);
Route::get('patients/{patient}/history', [PatientController::class, 'history'])->name('patients.history');

Route::resource('consultations', ConsultationController::class);
Route::get('consultations', [ConsultationController::class, 'index'])->name('consultations.index');
Route::resource('patients.consultations', ConsultationController::class);

Route::resource('medicaments', MedicamentController::class);

Route::resource('ordonnance-templates', OrdonnanceTemplateController::class);
Route::get('ordonnance-templates/{ordonnance_template}/data', [OrdonnanceTemplateController::class, 'data'])->name('ordonnance-templates.data');

Route::get('ordonnances', [OrdonnanceController::class, 'index'])->name('ordonnances.index');
Route::resource('ordonnances', OrdonnanceController::class)->only(['edit']);
Route::resource('consultations.ordonnances', OrdonnanceController::class);
Route::get('consultations/{consultation}/ordonnances/{ordonnance}/edit-medicaments', [OrdonnanceController::class, 'editMedicaments'])->name('consultations.ordonnances.editMedicaments');
Route::put('consultations/{consultation}/ordonnances/{ordonnance}/update-medicaments', [OrdonnanceController::class, 'updateMedicaments'])->name('consultations.ordonnances.updateMedicaments');
Route::get('consultations/{consultation}/ordonnances/{ordonnance}/download-pdf', [OrdonnanceController::class, 'downloadPdf'])->name('consultations.ordonnances.downloadPdf');

Route::get('doctor', [DoctorController::class, 'edit'])->name('doctor.edit');
Route::put('doctor', [DoctorController::class, 'update'])->name('doctor.update');