<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrdonnanceRequest extends FormRequest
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
            'date_ordo' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
            'ordonnance_template_id' => ['nullable', 'exists:ordonnance_templates,id'],
            'medicaments' => ['nullable', 'array'],
            'medicaments.*.id' => ['required', 'exists:medicaments,id'],
            'medicaments.*.posologie' => ['nullable', 'string', 'max:255'],
            'medicaments.*.duree' => ['nullable', 'string', 'max:255'],
            'medicaments.*.instructions' => ['nullable', 'string'],
            'medicaments.*.quantite' => ['nullable', 'string', 'max:255'],
        ];
    }
}