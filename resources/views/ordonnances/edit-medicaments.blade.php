 <x-app-layout>
    <x-slot name="title">
        Modifier les Médicaments de l'Ordonnance
    </x-slot>

    <div class="flex justify-between items-center mb-6">
        <x-action-button type="link" :href="route('consultations.ordonnances.show', [$consultation, $ordonnance])" color="primary" text="&larr; Retour à l'ordonnance" class="text-primary-600 hover:text-primary-800 transition-colors duration-300" />
    </div>

    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <div class="bg-primary-700 p-6">
            <h1 class="text-3xl font-bold text-white">Modifier les Médicaments pour Ordonnance du {{ \Carbon\Carbon::parse($ordonnance->date_ordo)->format('d/m/Y') }}</h1>
            <p class="text-primary-200 mt-1">Patient: {{ $consultation->patient->prenom }} {{ $consultation->patient->nom }}</p>
        </div>

        <div class="p-6 md:p-8">
            <form action="{{ route('consultations.ordonnances.updateMedicaments', [$consultation, $ordonnance]) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="space-y-6">
                    <!-- Medicaments Section -->
                    <div class="mt-8">
                        <h4 class="text-lg font-semibold text-neutral-700 mb-3">Médicaments Prescrits</h4>
                        <div id="medicaments-container" class="space-y-4">
                            <!-- Medicament fields will be added here by JavaScript -->
                        </div>
                        <button type="button" id="add-medicament" class="mt-4 bg-secondary-500 text-white px-4 py-2 rounded-md hover:bg-secondary-600 transition">Ajouter un Médicament</button>
                    </div>
                </div>

                <div class="mt-8 flex justify-end">
                    <x-action-button type="button" color="primary" text="Mettre à jour les Médicaments" />
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        const allMedicaments = @json($allMedicaments);
        const existingMedicaments = @json($ordonnance->medicaments);

        document.addEventListener('DOMContentLoaded', function () {
            const medicamentsContainer = document.getElementById('medicaments-container');
            const addMedicamentButton = document.getElementById('add-medicament');
            let medicamentIndex = 0;

            function addMedicamentField(medicament = null) {
                const div = document.createElement('div');
                div.classList.add('medicament-item', 'p-4', 'border', 'border-neutral-200', 'rounded-md', 'space-y-4');

                let medicamentOptions = '<option value="">Sélectionner un médicament</option>';
                allMedicaments.forEach(med => {
                    const selected = (medicament && medicament.id == med.id) ? 'selected' : '';
                    medicamentOptions += `<option value="${med.id}" ${selected}>${med.nom} (${med.dosage} ${med.forme})</option>`;
                });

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
                        <input type="text" name="medicaments[${medicamentIndex}][posologie]" id="medicaments_${medicamentIndex}_posologie" value="${medicament ? medicament.pivot.posologie : ''}" class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                    </div>
                    <div>
                        <label for="medicaments_${medicamentIndex}_duree" class="block text-sm font-medium text-neutral-700">Durée</label>
                        <input type="text" name="medicaments[${medicamentIndex}][duree]" id="medicaments_${medicamentIndex}_duree" value="${medicament ? medicament.pivot.duree : ''}" class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                    </div>
                    <div>
                        <label for="medicaments_${medicamentIndex}_instructions" class="block text-sm font-medium text-neutral-700">Instructions</label>
                        <textarea name="medicaments[${medicamentIndex}][instructions]" id="medicaments_${medicamentIndex}_instructions" rows="2" class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">${medicament && medicament.pivot.instructions ? medicament.pivot.instructions : ''}</textarea>
                    </div>
                    <div>
                        <label for="medicaments_${medicamentIndex}_quantite" class="block text-sm font-medium text-neutral-700">Quantité</label>
                        <input type="text" name="medicaments[${medicamentIndex}][quantite]" id="medicaments_${medicamentIndex}_quantite" value="${medicament ? medicament.pivot.quantite : '1'}" class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                    </div>
                `;
                medicamentsContainer.appendChild(div);
                medicamentIndex++;
            }

            // Pre-populate with existing medicaments
            existingMedicaments.forEach(medicament => addMedicamentField(medicament));

            // Add one medicament field if none exist
            if (existingMedicaments.length === 0) {
                addMedicamentField();
            }

            addMedicamentButton.addEventListener('click', () => addMedicamentField());

            medicamentsContainer.addEventListener('click', function(event) {
                if (event.target.classList.contains('remove-medicament')) {
                    event.target.closest('.medicament-item').remove();
                }
            });
        });
    </script>
    @endpush
</x-app-layout>