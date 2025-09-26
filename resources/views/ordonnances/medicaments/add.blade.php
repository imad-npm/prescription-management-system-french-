<x-app-layout>
    <x-slot name="title">
        Ajouter des Médicaments à l'Ordonnance
    </x-slot>

    <h1 class="text-2xl font-bold text-neutral-800 mb-6">Ajouter des médicaments à l'ordonnance du {{ \Carbon\Carbon::parse($ordonnance->date_ordo)->format('d/m/Y') }}</h1>
    <p class="text-neutral-600 mb-4">Consultation du {{ \Carbon\Carbon::parse($consultation->date_consultation)->format('d/m/Y à H:i') }} pour {{ $consultation->patient->prenom }} {{ $consultation->patient->nom }}</p>

    <div class="bg-white p-8 rounded-lg shadow-md max-w-4xl mx-auto">
        <form action="{{ route('ordonnances.medicaments.store', [$consultation, $ordonnance]) }}" method="POST">
            @csrf
            <div id="medicament-entries" class="space-y-6">
                @if (old('medicaments'))
                    @foreach (old('medicaments') as $index => $oldMedicament)
                        <div class="medicament-entry p-4 border border-neutral-200 rounded-md relative">
                            <button type="button" class="remove-medicament-entry absolute top-2 right-2 text-red-500 hover:text-red-700">X</button>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="medicaments_{{ $index }}_id" class="block text-sm font-medium text-neutral-700">Médicament</label>
                                    <select name="medicaments[{{ $index }}][id]" id="medicaments_{{ $index }}_id" required class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                                        <option value="">Sélectionner un médicament</option>
                                        @foreach ($allMedicaments as $medicament)
                                            <option value="{{ $medicament->id }}" @selected($medicament->id == $oldMedicament['id'])>{{ $medicament->nom }} ({{ $medicament->forme }} - {{ $medicament->dosage }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label for="medicaments_{{ $index }}_posologie" class="block text-sm font-medium text-neutral-700">Posologie</label>
                                    <input type="text" name="medicaments[{{ $index }}][posologie]" id="medicaments_{{ $index }}_posologie" value="{{ $oldMedicament['posologie'] ?? '' }}" class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                                </div>
                                <div>
                                    <label for="medicaments_{{ $index }}_duree" class="block text-sm font-medium text-neutral-700">Durée</label>
                                    <input type="text" name="medicaments[{{ $index }}][duree]" id="medicaments_{{ $index }}_duree" value="{{ $oldMedicament['duree'] ?? '' }}" class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                                </div>
                                <div class="md:col-span-2">
                                    <label for="medicaments_{{ $index }}_instructions" class="block text-sm font-medium text-neutral-700">Instructions</label>
                                    <textarea name="medicaments[{{ $index }}][instructions]" id="medicaments_{{ $index }}_instructions" rows="2" class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">{{ $oldMedicament['instructions'] ?? '' }}</textarea>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="medicament-entry p-4 border border-neutral-200 rounded-md relative">
                        <button type="button" class="remove-medicament-entry absolute top-2 right-2 text-red-500 hover:text-red-700">X</button>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="medicaments_0_id" class="block text-sm font-medium text-neutral-700">Médicament</label>
                                <select name="medicaments[0][id]" id="medicaments_0_id" required class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                                    <option value="">Sélectionner un médicament</option>
                                    @foreach ($allMedicaments as $medicament)
                                        <option value="{{ $medicament->id }}">{{ $medicament->nom }} ({{ $medicament->forme }} - {{ $medicament->dosage }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="medicaments_0_posologie" class="block text-sm font-medium text-neutral-700">Posologie</label>
                                <input type="text" name="medicaments[0][posologie]" id="medicaments_0_posologie" class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                            </div>
                            <div>
                                <label for="medicaments_0_duree" class="block text-sm font-medium text-neutral-700">Durée</label>
                                <input type="text" name="medicaments[0][duree]" id="medicaments_0_duree" class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                            </div>
                            <div class="md:col-span-2">
                                <label for="medicaments_0_instructions" class="block text-sm font-medium text-neutral-700">Instructions</label>
                                <textarea name="medicaments[0][instructions]" id="medicaments_0_instructions" rows="2" class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm"></textarea>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <button type="button" id="add-medicament-entry" class="mt-4 bg-neutral-200 text-neutral-800 px-4 py-2 rounded-md hover:bg-neutral-300 transition">+ Ajouter un autre médicament</button>

            <div class="mt-8 flex justify-end">
                <a href="{{ route('consultations.ordonnances.show', [$consultation, $ordonnance]) }}" class="bg-neutral-200 text-neutral-800 px-4 py-2 rounded-md hover:bg-neutral-300 transition mr-4">Annuler</a>
                <button type="submit" class="bg-primary-600 text-white px-4 py-2 rounded-md hover:bg-primary-700 transition">Enregistrer les Prescriptions</button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            let medicamentEntryIndex = {{ old('medicaments') ? count(old('medicaments')) : 1 }};
            const medicamentEntriesContainer = document.getElementById('medicament-entries');
            const addMedicamentEntryButton = document.getElementById('add-medicament-entry');

            addMedicamentEntryButton.addEventListener('click', function () {
                const newEntry = document.createElement('div');
                newEntry.classList.add('medicament-entry', 'p-4', 'border', 'border-neutral-200', 'rounded-md', 'relative');
                newEntry.innerHTML = `
                    <button type="button" class="remove-medicament-entry absolute top-2 right-2 text-red-500 hover:text-red-700">X</button>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="medicaments_${medicamentEntryIndex}_id" class="block text-sm font-medium text-neutral-700">Médicament</label>
                            <select name="medicaments[${medicamentEntryIndex}][id]" id="medicaments_${medicamentEntryIndex}_id" required class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                                <option value="">Sélectionner un médicament</option>
                                @foreach ($allMedicaments as $medicament)
                                    <option value="{{ $medicament->id }}">{{ $medicament->nom }} ({{ $medicament->forme }} - {{ $medicament->dosage }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="medicaments_${medicamentEntryIndex}_posologie" class="block text-sm font-medium text-neutral-700">Posologie</label>
                            <input type="text" name="medicaments[${medicamentEntryIndex}][posologie]" id="medicaments_${medicamentEntryIndex}_posologie" class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                        </div>
                        <div>
                            <label for="medicaments_${medicamentEntryIndex}_duree" class="block text-sm font-medium text-neutral-700">Durée</label>
                            <input type="text" name="medicaments[${medicamentEntryIndex}][duree]" id="medicaments_${medicamentEntryIndex}_duree" class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                        </div>
                        <div class="md:col-span-2">
                            <label for="medicaments_${medicamentEntryIndex}_instructions" class="block text-sm font-medium text-neutral-700">Instructions</label>
                            <textarea name="medicaments[${medicamentEntryIndex}][instructions]" id="medicaments_${medicamentEntryIndex}_instructions" rows="2" class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm"></textarea>
                        </div>
                    </div>
                `;
                medicamentEntriesContainer.appendChild(newEntry);
                medicamentEntryIndex++;
                attachRemoveListeners();
            });

            function attachRemoveListeners() {
                document.querySelectorAll('.remove-medicament-entry').forEach(button => {
                    button.onclick = function () {
                        if (medicamentEntriesContainer.children.length > 1) {
                            this.closest('.medicament-entry').remove();
                        } else {
                            alert('Vous devez prescrire au moins un médicament.');
                        }
                    };
                });
            }

            attachRemoveListeners(); // Attach listeners to initial entries
        });
    </script>
</x-app-layout>
