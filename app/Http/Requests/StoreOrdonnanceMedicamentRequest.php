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
            'medicaments' => ['required', 'array', 'min:1'],
            'medicaments.*.id' => ['required', 'exists:medicaments,id'],
            'medicaments.*.posologie' => ['nullable', 'string', 'max:255'],
            'medicaments.*.duree' => ['nullable', 'string', 'max:100'],
            'medicaments.*.instructions' => ['nullable', 'string'],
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
            'medicaments.required' => 'Veuillez ajouter au moins un médicament.',
            'medicaments.array' => 'Les médicaments doivent être un tableau.',
            'medicaments.min' => 'Veuillez ajouter au moins un médicament.',
            'medicaments.*.id.required' => 'Le champ médicament est obligatoire.',
            'medicaments.*.id.exists' => 'Le médicament sélectionné est invalide.',
            'medicaments.*.posologie.max' => 'La posologie ne doit pas dépasser 255 caractères.',
            'medicaments.*.duree.max' => 'La durée ne doit pas dépasser 100 caractères.',
        ];
    }
}