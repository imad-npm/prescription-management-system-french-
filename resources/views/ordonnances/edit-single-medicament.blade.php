<x-app-layout>
    <x-slot name="title">
        Modifier le Médicament de l'Ordonnance
    </x-slot>

    <div class="flex justify-between items-center mb-6">
        <a href="{{ route('consultations.ordonnances.editMedicaments', [$consultation, $ordonnance]) }}" class="text-primary-600 hover:text-primary-800 transition-colors duration-300">&larr; Retour à la liste des médicaments</a>
    </div>

    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <div class="bg-primary-700 p-6">
            <h1 class="text-3xl font-bold text-white">Modifier {{ $medicament->nom }}</h1>
            <p class="text-primary-200 mt-1">Ordonnance du {{ \Carbon\Carbon::parse($ordonnance->date_ordo)->format('d/m/Y') }} pour {{ $consultation->patient->prenom }} {{ $consultation->patient->nom }}</p>
        </div>

        <div class="p-6 md:p-8">
            <form action="{{ route('consultations.ordonnances.medicaments.update', [$consultation, $ordonnance, $ordonnanceMedicament]) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <x-form-group name="posologie" label="Posologie" type="text" :value="old('posologie', $ordonnanceMedicament->posologie)" />
                <x-form-group name="duree" label="Durée" type="text" :value="old('duree', $ordonnanceMedicament->duree)" />
                <x-form-group name="quantite" label="Quantité" type="text" :value="old('quantite', $ordonnanceMedicament->quantite)" />
                <x-form-group name="instructions" label="Instructions" type="textarea" :value="old('instructions', $ordonnanceMedicament->instructions)" />

                <div class="flex justify-end mt-6">
                    <x-action-button type="submit" color="primary" text="Mettre à jour le Médicament" />
                </div>
            </form>
        </div>
    </div>
</x-app-layout>