<x-app-layout>
    <x-slot name="title">
        Modifier Médicament de l'Ordonnance
    </x-slot>

    <div class="flex justify-between items-center mb-6">
        <a href="{{ route('ordonnances.show', $ordonnance) }}" class="text-primary-600 hover:text-primary-800 transition-colors duration-300">&larr; Retour à l'ordonnance</a>
    </div>

    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <div class="bg-primary-700 p-6">
            <h1 class="text-3xl font-bold text-white">Modifier Médicament: {{ $medicament->nom }}</h1>
            <p class="text-primary-200 mt-1">Ordonnance du {{ \Carbon\Carbon::parse($ordonnance->date_ordo)->format('d/m/Y') }} pour {{ $ordonnance->consultation->patient->prenom }} {{ $ordonnance->consultation->patient->nom }}</p>
        </div>

        <div class="p-6 md:p-8">
            <form action="{{ route('ordonnances.medicaments.update', [$ordonnance, $medicament]) }}" method="POST" class="space-y-8">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <x-form-group
                        name="posologie"
                        label="Posologie"
                        type="text"
                        value="{{ old('posologie', $medicament->pivot->posologie) }}"
                    />
                    <x-form-group
                        name="duree"
                        label="Durée"
                        type="text"
                        value="{{ old('duree', $medicament->pivot->duree) }}"
                    />
                    <x-form-group
                        name="quantite"
                        label="Quantité"
                        type="text"
                        value="{{ old('quantite', $medicament->pivot->quantite) }}"
                    />
                </div>
                <x-form-group
                    name="instructions"
                    label="Instructions"
                    type="textarea"
                    value="{{ old('instructions', $medicament->pivot->instructions) }}"
                />

                <div class="mt-8 flex justify-end border-t border-neutral-200 pt-6">
                    <x-action-button type="submit" color="primary" text="Mettre à jour le Médicament" />
                </div>
            </form>
        </div>
    </div>
</x-app-layout>