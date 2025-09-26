@props(['index', 'medicaments', 'selectedMedicament' => null, 'posologie' => '', 'duree' => '', 'instructions' => '', 'quantite' => '1'])

<div class="medicament-item p-4 border border-neutral-200 rounded-md space-y-4">
    <div class="flex justify-end">
        <button type="button" class="remove-medicament text-red-600 hover:text-red-800">&times; Supprimer</button>
    </div>
    <x-form-group label="Médicament" for="medicaments_{{ $index }}_id">
        <select name="medicaments[{{ $index }}][id]" id="medicaments_{{ $index }}_id" required class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
            <option value="">Sélectionner un médicament</option>
            @foreach($medicaments as $med)
                <option value="{{ $med->id }}" {{ $selectedMedicament == $med->id ? 'selected' : '' }}>
                    {{ $med->nom }} ({{ $med->dosage }} {{ $med->forme }})
                </option>
            @endforeach
        </select>
    </x-form-group>

    <x-form-group label="Posologie" for="medicaments_{{ $index }}_posologie">
        <input type="text" name="medicaments[{{ $index }}][posologie]" id="medicaments_{{ $index }}_posologie" value="{{ $posologie }}" class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
    </x-form-group>

    <x-form-group label="Durée" for="medicaments_{{ $index }}_duree">
        <input type="text" name="medicaments[{{ $index }}][duree]" id="medicaments_{{ $index }}_duree" value="{{ $duree }}" class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
    </x-form-group>

    <x-form-group label="Instructions" for="medicaments_{{ $index }}_instructions">
        <textarea name="medicaments[{{ $index }}][instructions]" id="medicaments_{{ $index }}_instructions" rows="2" class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">{{ $instructions }}</textarea>
    </x-form-group>

    <x-form-group label="Quantité" for="medicaments_{{ $index }}_quantite">
        <input type="text" name="medicaments[{{ $index }}][quantite]" id="medicaments_{{ $index }}_quantite" value="{{ $quantite }}" class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
    </x-form-group>
</div>
