<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrdonnanceMedicamentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'medicament_id' => ['required', 'exists:medicaments,id'],
            'posologie' => ['nullable', 'string', 'max:255'],
            'duree' => ['nullable', 'string', 'max:100'],
            'instructions' => ['nullable', 'string'],
            'quantite' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'medicament_id.required' => 'Le champ médicament est obligatoire.',
            'medicament_id.exists' => 'Le médicament sélectionné est invalide.',
            'posologie.max' => 'La posologie ne doit pas dépasser 255 caractères.',
            'duree.max' => 'La durée ne doit pas dépasser 100 caractères.',
        ];
    }
}