<x-app-layout>
    <x-slot name="title">
        Créer une nouvelle Ordonnance
    </x-slot>

    <div class="flex justify-between items-center mb-6">
        <a href="{{ route('consultations.show', $consultation) }}" class="text-primary-600 hover:text-primary-800 transition-colors duration-300">&larr; Retour à la consultation</a>
    </div>

    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <div class="bg-primary-700 p-6">
            <h1 class="text-3xl font-bold text-white">Nouvelle Ordonnance pour Consultation du {{ \Carbon\Carbon::parse($consultation->date_consultation)->format('d/m/Y à H:i') }}</h1>
            <p class="text-primary-200 mt-1">Patient: {{ $consultation->patient->prenom }} {{ $consultation->patient->nom }}</p>
        </div>

        <div class="p-6 md:p-8">
            <form action="{{ route('consultations.ordonnances.store', $consultation) }}" method="POST">
                @csrf
                <div class="space-y-6">
                    <!-- Date Ordonnance -->
                    <x-form-group
                        name="date_ordo"
                        label="Date de l'ordonnance"
                        type="date"
                        value="{{ old('date_ordo', now()->format('Y-m-d')) }}"
                        required="true"
                    />

                    <!-- Notes -->
                    <x-form-group
                        name="notes"
                        label="Notes (instructions générales)"
                        type="textarea"
                        value="{{ old('notes') }}"
                    />

                    <!-- Template Selector -->
                    <x-form-group
                        name="template_selector"
                        label="Utiliser un modèle d'ordonnance"
                        type="select"
                        :options="$templates->pluck('name', 'id')->prepend('-- Sélectionner un modèle --', '')->all()"
                        value="{{ old('template_selector') }}"
                    />

                    <!-- Medicaments Section -->
                    <div class="mt-8">
                        <h4 class="text-lg font-semibold text-neutral-700 mb-3">Médicaments Prescrits</h4>
                        <div id="medicaments-container" class="space-y-4">
                            <!-- Medicament fields will be added here -->
                        </div>
                        <x-action-button type="button" id="add-medicament" color="secondary" text="Ajouter un Médicament" />
                    </div>
                </div>

                <div class="mt-8 flex justify-end">
                    <x-action-button type="submit" color="primary" text="Créer l'Ordonnance" />
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        const allMedicaments = @json($medicaments);
        const templateDataUrl = "{{ route('ordonnance-templates.data', ':templateId') }}";

        document.addEventListener('DOMContentLoaded', function () {
            const medicamentsContainer = document.getElementById('medicaments-container');
            const addMedicamentButton = document.getElementById('add-medicament');
            
            const templateSelector = document.getElementById('template_selector');
            let medicamentIndex = 0;

            function addMedicamentField(medicament = null) {
                const div = document.createElement('div');
                div.classList.add('medicament-item', 'p-4', 'border', 'border-neutral-200', 'rounded-md', 'space-y-4');

                let medicamentOptions = '<option value="">Sélectionner un médicament</option>';
                allMedicaments.forEach(med => {
                    const selected = (medicament && medicament.id == med.id) ? 'selected' : '';
                    medicamentOptions += `<option value="${med.id}" ${selected}>${med.nom} (${med.dosage} ${med.forme})</option>`;
                });

                const posologie = medicament && medicament.pivot ? medicament.pivot.posologie : (medicament ? medicament.posologie : '');
                const duree = medicament && medicament.pivot ? medicament.pivot.duree : (medicament ? medicament.duree : '');
                const instructions = medicament && medicament.pivot ? medicament.pivot.instructions : (medicament ? medicament.instructions : '');
                const quantite = medicament && medicament.pivot ? medicament.pivot.quantite : (medicament ? medicament.quantite : '1');

                div.innerHTML = `
                    <div class="flex justify-end">
                        <button type="button" class="remove-medicament text-red-600 hover:text-red-800">&times; Supprimer</button>
                    </div>
                    <div>
                        <label for="medicaments_${medicamentIndex}_id" class="block text-sm font-medium text-neutral-700">Médicament</label>
                        <select name="medicaments[${medicamentIndex}][id]" id="medicaments_${medicamentIndex}_id" required class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                            ${medicamentOptions}
                        </select>
                    </div>
                    <div>
                        <label for="medicaments_${medicamentIndex}_posologie" class="block text-sm font-medium text-neutral-700">Posologie</label>
                        <input type="text" name="medicaments[${medicamentIndex}][posologie]" id="medicaments_${medicamentIndex}_posologie" value="${posologie}" class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                    </div>
                    <div>
                        <label for="medicaments_${medicamentIndex}_duree" class="block text-sm font-medium text-neutral-700">Durée</label>
                        <input type="text" name="medicaments[${medicamentIndex}][duree]" id="medicaments_${medicamentIndex}_duree" value="${duree}" class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                    </div>
                    <div>
                        <label for="medicaments_${medicamentIndex}_instructions" class="block text-sm font-medium text-neutral-700">Instructions</label>
                        <textarea name="medicaments[${medicamentIndex}][instructions]" id="medicaments_${medicamentIndex}_instructions" rows="2" class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">${instructions}</textarea>
                    </div>
                    <div>
                        <label for="medicaments_${medicamentIndex}_quantite" class="block text-sm font-medium text-neutral-700">Quantité</label>
                        <input type="text" name="medicaments[${medicamentIndex}][quantite]" id="medicaments_${medicamentIndex}_quantite" value="${quantite}" class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                    </div>
                `;
                medicamentsContainer.appendChild(div);
                medicamentIndex++;
            }

            // Add one medicament field by default
            addMedicamentField();

            addMedicamentButton.addEventListener('click', () => addMedicamentField());

            medicamentsContainer.addEventListener('click', function(event) {
                if (event.target.classList.contains('remove-medicament')) {
                    event.target.closest('.medicament-item').remove();
                }
            });

            templateSelector.addEventListener('change', function() {
                const templateId = this.value;
                if (templateId) {
                    // Clear existing medicaments
                    medicamentsContainer.innerHTML = '';
                    medicamentIndex = 0; // Reset index

                    fetch(templateDataUrl.replace(':templateId', templateId))
                        .then(response => response.json())
                        .then(data => {
                            data.forEach(medicament => addMedicamentField(medicament));
                        })
                        .catch(error => console.error('Error loading template medicaments:', error));
                } else {
                    // If no template selected, clear and add one empty field
                    medicamentsContainer.innerHTML = '';
                    medicamentIndex = 0;
                    addMedicamentField();
                }
            });
        });
    </script>
    @endpush
</x-app-layout>
