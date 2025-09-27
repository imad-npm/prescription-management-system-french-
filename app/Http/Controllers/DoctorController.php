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

    public function update(Request $request)
    {
        $doctor = User::first();
        if (!$doctor) {
            // This case should ideally not happen if edit() creates one, but good for robustness
            return redirect()->route('doctor.edit')->with('error', 'Doctor not found.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $doctor->id,
            'address' => 'nullable|string|max:255',
            'tel' => 'nullable|string|max:255',
            'prix_consultation' => 'nullable|numeric|min:0',
        ]);

        $doctor->update([
            'name' => $request->name,
            'email' => $request->email,
            'address' => $request->address,
            'tel' => $request->tel,
            'prix_consultation' => $request->prix_consultation,
        ]);

        return redirect()->route('doctor.edit')->with('success', 'Informations mises à jour avec succès.');
    }
}
