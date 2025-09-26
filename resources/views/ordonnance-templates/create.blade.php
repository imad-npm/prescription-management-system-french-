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

        console.log('allMedicaments:', allMedicaments); // Debugging allMedicaments

        document.addEventListener('DOMContentLoaded', function () {
            const medicamentsContainer = document.getElementById('medicaments-container');
            const addMedicamentButton = document.getElementById('add-medicament');
            let medicamentIndex = 0;

            function addMedicamentField(medicament = null) {
                const medicamentData = {
                    index: medicamentIndex,
                    medicaments: allMedicaments, // Pass all medicaments for the select options
                    selectedMedicament: medicament ? medicament.id : null,
                    posologie: medicament ? medicament.posologie : '',
                    duree: medicament ? medicament.duree : '',
                    instructions: medicament ? medicament.instructions : '',
                    quantite: medicament ? medicament.quantite : '1',
                };

                fetch('{{ route('components.render', ['component' => 'medicament-form-row']) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        component: 'medicament-form-row',
                        data: medicamentData
                    })
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.text();
                })
                .then(html => {
                    const div = document.createElement('div');
                    div.innerHTML = html;
                    medicamentsContainer.appendChild(div.firstElementChild);
                    medicamentIndex++;

                    // Initialize Select2 on the newly added select field
                    $('#medicaments-container .medicament-select').last().select2({
                        placeholder: "Sélectionner un médicament",
                        allowClear: true,
                        language: "fr"
                    });
                })
                .catch(error => console.error('Error rendering medicament form row:', error));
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
