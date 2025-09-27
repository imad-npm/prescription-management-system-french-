<x-app-layout>
    <x-slot name="title">
        Modifier la Consultation
    </x-slot>

    <div class="bg-white p-8 rounded-lg shadow-md max-w-4xl mx-auto">
        <form action="{{ route('consultations.update', $consultation) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Consultation Details Section -->
            <div class="mb-8 p-6 border border-neutral-200 rounded-lg bg-neutral-50">
                <h2 class="text-2xl font-bold text-neutral-800 mb-4">Détails de la Consultation</h2>
                <div class="space-y-6">
                    <div>
                        <label for="date_consultation" class="block text-sm font-medium text-neutral-700">Date de la consultation</label>
                        <input type="datetime-local" name="date_consultation" id="date_consultation" value="{{ old('date_consultation', \Carbon\Carbon::parse($consultation->date_consultation)->format('Y-m-d\TH:i')) }}" required class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                    </div>
                    <div>
                        <label for="motif" class="block text-sm font-medium text-neutral-700">Motif de la consultation</label>
                        <input type="text" name="motif" id="motif" value="{{ old('motif', $consultation->motif) }}" required class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                    </div>
                    <div>
                        <label for="diagnostic" class="block text-sm font-medium text-neutral-700">Diagnostic</label>
                        <textarea name="diagnostic" id="diagnostic" rows="4" class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">{{ old('diagnostic', $consultation->diagnostic) }}</textarea>
                    </div>
                    <div>
                        <label for="notes" class="block text-sm font-medium text-neutral-700">Notes supplémentaires</label>
                        <textarea name="notes" id="notes" rows="3" class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">{{ old('notes', $consultation->notes) }}</textarea>
                    </div>
                    <div>
                        <label for="prix" class="block text-sm font-medium text-neutral-700">Prix de la consultation (en €)</label>
                        <input type="number" step="0.01" name="prix" id="prix" value="{{ old('prix', $consultation->prix) }}" class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                    </div>
                </div>
            </div>

            <!-- Ordonnances Section -->
            <div class="mb-8 p-6 border border-neutral-200 rounded-lg bg-neutral-50">
                <h2 class="text-2xl font-bold text-neutral-800 mb-4">Ordonnances</h2>
                <div id="ordonnances-container" class="space-y-6">
                    <!-- Existing Ordonnances will be rendered here by JS -->
                </div>
                <button type="button" id="add-ordonnance" class="mt-6 bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition">Ajouter une Ordonnance</button>
            </div>

            <div class="mt-8 flex justify-end">
                <a href="{{ route('consultations.show', $consultation) }}" class="bg-neutral-200 text-neutral-800 px-4 py-2 rounded-md hover:bg-neutral-300 transition mr-4">Annuler</a>
                <button type="submit" class="bg-primary-600 text-white px-4 py-2 rounded-md hover:bg-primary-700 transition">Mettre à jour la Consultation</button>
            </div>
        </form>
    </div>

    @push('scripts')
    <script>
        const allMedicaments = @json($allMedicaments);
        const consultationData = @json($consultation->load('ordonnances.medicaments'));

        document.addEventListener('DOMContentLoaded', function () {
            const ordonnancesContainer = document.getElementById('ordonnances-container');
            const addOrdonnanceButton = document.getElementById('add-ordonnance');
            let ordonnanceIndex = 0; // To keep track of ordonnance fields

            function addOrdonnanceField(ordonnance = null) {
                const currentOrdonnanceIndex = ordonnanceIndex++;
                const div = document.createElement('div');
                div.classList.add('ordonnance-item', 'p-4', 'border', 'border-primary-200', 'rounded-md', 'bg-white', 'shadow-sm', 'space-y-4', 'relative');
                
                const dateOrdo = ordonnance ? ordonnance.date_ordo.substring(0, 10) : new Date().toISOString().substring(0, 10);
                const notes = ordonnance ? ordonnance.notes : '';

                div.innerHTML = `
                    <input type="hidden" name="ordonnances[${currentOrdonnanceIndex}][id]" value="${ordonnance ? ordonnance.id : ''}">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-xl font-semibold text-primary-700">Ordonnance ${currentOrdonnanceIndex + 1}</h3>
                        <button type="button" class="remove-ordonnance text-red-600 hover:text-red-800">&times; Supprimer l'ordonnance</button>
                    </div>
                    <div>
                        <label for="ordonnances_${currentOrdonnanceIndex}_date_ordo" class="block text-sm font-medium text-neutral-700">Date de l'ordonnance</label>
                        <input type="date" name="ordonnances[${currentOrdonnanceIndex}][date_ordo]" id="ordonnances_${currentOrdonnanceIndex}_date_ordo" value="${dateOrdo}" required class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                    </div>
                    <div>
                        <label for="ordonnances_${currentOrdonnanceIndex}_notes" class="block text-sm font-medium text-neutral-700">Notes (instructions générales)</label>
                        <textarea name="ordonnances[${currentOrdonnanceIndex}][notes]" id="ordonnances_${currentOrdonnanceIndex}_notes" rows="3" class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">${notes}</textarea>
                    </div>

                    <div class="mt-6 p-4 border border-neutral-200 rounded-md bg-neutral-50">
                        <h4 class="text-lg font-semibold text-neutral-700 mb-3">Médicaments Prescrits</h4>
                        <div id="medicaments-container-${currentOrdonnanceIndex}" class="space-y-4 medicaments-container">
                            <!-- Medicament fields for this ordonnance -->
                        </div>
                        <button type="button" class="add-medicament mt-4 bg-secondary-500 text-white px-4 py-2 rounded-md hover:bg-secondary-600 transition" data-ordonnance-index="${currentOrdonnanceIndex}">Ajouter un Médicament</button>
                    </div>
                `;
                ordonnancesContainer.appendChild(div);

                if (ordonnance && ordonnance.medicaments) {
                    ordonnance.medicaments.forEach(medicament => addMedicamentField(currentOrdonnanceIndex, medicament));
                }
            }

            function addMedicamentField(ordonnanceIdx, medicament = null) {
                const medicamentsContainer = document.getElementById(`medicaments-container-${ordonnanceIdx}`);
                const currentMedicamentIndex = medicamentsContainer.children.length;
                const div = document.createElement('div');
                div.classList.add('medicament-item', 'p-3', 'border', 'border-neutral-300', 'rounded-md', 'space-y-3', 'bg-white');

                let medicamentOptions = '<option value="">Sélectionner un médicament</option>';
                allMedicaments.forEach(med => {
                    const selected = (medicament && medicament.id == med.id) ? 'selected' : '';
                    medicamentOptions += `<option value="${med.id}" ${selected}>${med.nom} (${med.dosage} ${med.forme})</option>`;
                });

                const posologie = medicament && medicament.pivot ? medicament.pivot.posologie : '';
                const duree = medicament && medicament.pivot ? medicament.pivot.duree : '';
                const instructions = medicament && medicament.pivot ? medicament.pivot.instructions : '';

                div.innerHTML = `
                    <div class="flex justify-end">
                        <button type="button" class="remove-medicament text-red-600 hover:text-red-800">&times; Retirer</button>
                    </div>
                    <input type="hidden" name="ordonnances[${ordonnanceIdx}][medicaments][${currentMedicamentIndex}][id]" value="${medicament ? medicament.id : ''}">
                    <div>
                        <label for="ordonnances_${ordonnanceIdx}_medicaments_${currentMedicamentIndex}_medicament_id" class="block text-sm font-medium text-neutral-700">Médicament</label>
                        <select name="ordonnances[${ordonnanceIdx}][medicaments][${currentMedicamentIndex}][medicament_id]" id="ordonnances_${ordonnanceIdx}_medicaments_${currentMedicamentIndex}_medicament_id" required class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                            ${medicamentOptions}
                        </select>
                    </div>
                    <div>
                        <label for="ordonnances_${ordonnanceIdx}_medicaments_${currentMedicamentIndex}_posologie" class="block text-sm font-medium text-neutral-700">Posologie</label>
                        <input type="text" name="ordonnances[${ordonnanceIdx}][medicaments][${currentMedicamentIndex}][posologie]" id="ordonnances_${ordonnanceIdx}_medicaments_${currentMedicamentIndex}_posologie" value="${posologie}" class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                    </div>
                    <div>
                        <label for="ordonnances_${ordonnanceIdx}_medicaments_${currentMedicamentIndex}_duree" class="block text-sm font-medium text-neutral-700">Durée</label>
                        <input type="text" name="ordonnances[${ordonnanceIdx}][medicaments][${currentMedicamentIndex}][duree]" id="ordonnances_${ordonnanceIdx}_medicaments_${currentMedicamentIndex}_duree" value="${duree}" class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                    </div>
                    <div>
                        <label for="ordonnances_${ordonnanceIdx}_medicaments_${currentMedicamentIndex}_instructions" class="block text-sm font-medium text-neutral-700">Instructions</label>
                        <textarea name="ordonnances[${ordonnanceIdx}][medicaments][${currentMedicamentIndex}][instructions]" id="ordonnances_${ordonnanceIdx}_medicaments_${currentMedicamentIndex}_instructions" rows="2" class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">${instructions}</textarea>
                    </div>
                `;
                medicamentsContainer.appendChild(div);
            }

            if (consultationData.ordonnances && consultationData.ordonnances.length > 0) {
                consultationData.ordonnances.forEach(ordonnance => addOrdonnanceField(ordonnance));
            } else {
                addOrdonnanceField();
            }

            addOrdonnanceButton.addEventListener('click', () => addOrdonnanceField());

            ordonnancesContainer.addEventListener('click', function(event) {
                if (event.target.classList.contains('remove-ordonnance')) {
                    event.target.closest('.ordonnance-item').remove();
                } else if (event.target.classList.contains('add-medicament')) {
                    const ordonnanceIndex = event.target.dataset.ordonnanceIndex;
                    addMedicamentField(ordonnanceIndex);
                } else if (event.target.classList.contains('remove-medicament')) {
                    event.target.closest('.medicament-item').remove();
                }
            });
        });
    </script>
    @endpush
</x-app-layout>