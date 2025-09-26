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

        console.log('allMedicaments:', allMedicaments); // Debugging allMedicaments

        document.addEventListener('DOMContentLoaded', function () {
            const medicamentsContainer = document.getElementById('medicaments-container');
            const addMedicamentButton = document.getElementById('add-medicament');
            const templateSelector = document.getElementById('template_selector');
            let medicamentIndex = 0;

            console.log('addMedicamentButton element:', addMedicamentButton); // Check if button is found
            addMedicamentButton.addEventListener('click', () => {
                console.log('Add Medicament button clicked!'); // Check if click event fires
                addMedicamentField();
            });


            function addMedicamentField(medicament = null) {
                console.log('addMedicamentField called with:', medicament); // Check if function is called
                const medicamentData = {
                    index: medicamentIndex,
                    medicaments: allMedicaments, // Pass all medicaments for the select options
                    selectedMedicament: medicament ? medicament.id : null,
                    posologie: medicament && medicament.pivot ? medicament.pivot.posologie : (medicament ? medicament.posologie : ''),
                    duree: medicament && medicament.pivot ? medicament.pivot.duree : (medicament ? medicament.duree : ''),
                    instructions: medicament && medicament.pivot ? medicament.pivot.instructions : (medicament ? medicament.instructions : ''),
                    quantite: medicament && medicament.pivot ? medicament.pivot.quantite : (medicament ? medicament.quantite : '1'),
                };

                console.log('Medicament data for AJAX:', medicamentData); // Check data being sent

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
                    console.log('AJAX response received:', response); // Check raw response
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.text();
                })
                .then(html => {
                    console.log('AJAX HTML received:', html);
                    const div = document.createElement('div');
                    div.innerHTML = html;
                    medicamentsContainer.appendChild(div.firstElementChild);
                    medicamentIndex++;
                    console.log('Medicament field added. New index:', medicamentIndex);

                    // Initialize Select2 on the newly added select field
                    $('#medicaments-container .medicament-select').last().select2({
                        placeholder: "Sélectionner un médicament",
                        allowClear: true,
                        language: "fr"
                    });
                })
                .catch(error => console.error('Error rendering medicament form row:', error));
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
