<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreConsultationRequest extends FormRequest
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
            'patient_id' => ['required', 'exists:patients,id'], // Add validation for patient_id
            'motif' => ['required', 'string', 'max:255'],
            'diagnostic' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
            'date_consultation' => ['required', 'date'],
            'prix' => ['nullable', 'numeric', 'min:0'],
        ];
    }
}
