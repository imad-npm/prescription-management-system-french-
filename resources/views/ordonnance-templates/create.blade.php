<x-app-layout>
    <x-slot name="title">
        Créer un Modèle d'Ordonnance
    </x-slot>

    <h1 class="text-2xl font-bold text-neutral-800 mb-6">Créer un nouveau modèle d'ordonnance</h1>

    <div class="bg-white p-8 rounded-lg shadow-md max-w-2xl mx-auto">
        <form action="{{ route('ordonnance-templates.store') }}" method="POST">
            @csrf
            <div class="space-y-6">
                <x-form-group
                    name="name"
                    label="Nom du modèle"
                    type="text"
                    value="{{ old('name') }}"
                    required="true"
                />

                <x-form-group
                    name="description"
                    label="Description"
                    type="textarea"
                    value="{{ old('description') }}"
                />

                <!-- Medicaments Section -->
                <div class="mt-8">
                    <h4 class="text-lg font-semibold text-neutral-700 mb-3">Médicaments du modèle</h4>
                    <div id="medicaments-container" class="space-y-4">
                        <!-- Medicament fields will be added here -->
                    </div>
                    <button type="button" id="add-medicament" class="mt-4 bg-secondary-500 text-white px-4 py-2 rounded-md hover:bg-secondary-600 transition">Ajouter un Médicament</button>
                </div>
            </div>

            <div class="mt-8 flex justify-end">
                <a href="{{ route('ordonnance-templates.index') }}" class="bg-neutral-200 text-neutral-800 px-4 py-2 rounded-md hover:bg-neutral-300 transition mr-4">Annuler</a>
                <button type="submit" class="bg-primary-600 text-white px-4 py-2 rounded-md hover:bg-primary-700 transition">Enregistrer le Modèle</button>
            </div>
        </form>
    </div>

    @push('scripts')
    <script>
        const allMedicaments = @json($medicaments);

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

                const posologie = medicament ? medicament.posologie : '';
                const duree = medicament ? medicament.duree : '';
                const instructions = medicament ? medicament.instructions : '';
                const quantite = medicament ? medicament.quantite : '1';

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
