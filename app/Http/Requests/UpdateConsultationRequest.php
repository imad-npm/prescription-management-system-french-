<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateConsultationRequest extends FormRequest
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
            'motif' => ['required', 'string', 'max:255'],
            'diagnostic' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
            'date_consultation' => ['required', 'date'],
            'prix' => ['nullable', 'numeric', 'min:0'],

            'ordonnances' => ['nullable', 'array'],
            'ordonnances.*.id' => ['nullable', 'exists:ordonnances,id'],
            'ordonnances.*.date_ordo' => ['required', 'date'],
            'ordonnances.*.notes' => ['nullable', 'string'],

            'ordonnances.*.medicaments' => ['nullable', 'array'],
            'ordonnances.*.medicaments.*.medicament_id' => ['required', 'exists:medicaments,id'],
            'ordonnances.*.medicaments.*.posologie' => ['nullable', 'string', 'max:255'],
            'ordonnances.*.medicaments.*.duree' => ['nullable', 'string', 'max:255'],
            'ordonnances.*.medicaments.*.instructions' => ['nullable', 'string'],
        ];
    }
}
