<x-app-layout>
    <x-slot name="title">
        Modifier Médicament du Modèle d'Ordonnance
    </x-slot>

    <div class="flex justify-between items-center mb-6">
        <a href="{{ route('ordonnance-templates.medicaments.index', $ordonnanceTemplate) }}" class="text-primary-600 hover:text-primary-800 transition-colors duration-300">&larr; Retour à la liste des médicaments</a>
    </div>

    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <div class="bg-primary-700 p-6">
            <h1 class="text-3xl font-bold text-white">Modifier Médicament: {{ $medicament->nom }}</h1>
            <p class="text-primary-200 mt-1">Modèle: {{ $ordonnanceTemplate->name }}</p>
        </div>

        <div class="p-6 md:p-8">
            <form action="{{ route('ordonnance-templates.medicaments.update', [$ordonnanceTemplate, $medicament]) }}" method="POST" class="space-y-8">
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