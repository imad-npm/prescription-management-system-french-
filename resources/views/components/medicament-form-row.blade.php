@props([
    'index',
    'medicaments',
    'selectedMedicament' => null,
    'posologie' => '',
    'duree' => '',
    'instructions' => '',
    'quantite' => '1',
])

<div class="medicament-item p-4 border border-neutral-200 rounded-md space-y-4">
    <div class="flex justify-end">
        <button type="button" class="remove-medicament text-red-600 hover:text-red-800">&times; Supprimer</button>
    </div>

    <x-form-group
        name="medicaments[{{ $index }}][id]"
        label="Médicament"
        type="select"
        :options="$medicaments->mapWithKeys(fn($med) => [
            $med['id'] => $med['nom'] . ' (' . $med['dosage'] . ' ' . $med['forme'] . ')'
        ])->prepend('-- Sélectionner un médicament --', '')->all()"
        value="{{ old('medicaments.' . $index . '.id', $selectedMedicament) }}"
        required="true"
        class="medicament-select" {{-- Add a class to target with Select2 --}}
        :select2="true" {{-- Enable Select2 for this dynamic select --}}
    />
 
    <x-form-group
        name="medicaments[{{ $index }}][posologie]"
        label="Posologie"
        type="text"
        value="{{ old('medicaments.' . $index . '.posologie', $posologie) }}"
    />

    <x-form-group
        name="medicaments[{{ $index }}][duree]"
        label="Durée"
        type="text"
        value="{{ old('medicaments.' . $index . '.duree', $duree) }}"
    />

    <x-form-group
        name="medicaments[{{ $index }}][instructions]"
        label="Instructions"
        type="textarea"
        rows="2"
        value="{{ old('medicaments.' . $index . '.instructions', $instructions) }}"
    />

    <x-form-group
        name="medicaments[{{ $index }}][quantite]"
        label="Quantité"
        type="text"
        value="{{ old('medicaments.' . $index . '.quantite', $quantite) }}"
    />
</div>