<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class DoctorController extends Controller
{
    public function edit()
    {
        $doctor = User::first();
        if (!$doctor) {
            // Handle case where no user exists, e.g., create a default one or redirect
            $doctor = User::create([
                'name' => 'Dr. Default',
                'email' => 'default@example.com',
                'password' => bcrypt('password'), // You might want a more secure way to handle this
                'address' => 'Default Address',
                'tel' => '000-000-0000',
            ]);
        }
        return view('doctor.edit', compact('doctor'));
    }

    public function update(UpdateDoctorRequest $request)
    {
        $doctor = User::first();
        if (!$doctor) {
            // This case should ideally not happen if edit() creates one, but good for robustness
            return redirect()->route('doctor.edit')->with('error', 'Doctor not found.');
        }

        $doctor->update($request->validated());

        return redirect()->route('doctor.edit')->with('success', 'Informations mises à jour avec succès.');
    }
}
