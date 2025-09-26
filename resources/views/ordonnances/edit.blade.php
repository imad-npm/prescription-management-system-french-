<x-app-layout>
    <x-slot name="title">
        Modifier l'Ordonnance
    </x-slot>

    <h1 class="text-2xl font-bold text-neutral-800 mb-6">Modifier l'Ordonnance du {{ \Carbon\Carbon::parse($ordonnance->date_ordo)->format('d/m/Y') }}</h1>
    <p class="text-neutral-600 mb-4">Consultation du {{ \Carbon\Carbon::parse($consultation->date_consultation)->format('d/m/Y à H:i') }} pour {{ $consultation->patient->prenom }} {{ $consultation->patient->nom }}</p>

    <div class="bg-white p-8 rounded-lg shadow-md max-w-2xl mx-auto">
        <form action="{{ route('consultations.ordonnances.update', [$consultation, $ordonnance]) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="space-y-6">
                <x-form-group name="date_ordo" label="Date de l'ordonnance" type="date" :value="\Carbon\Carbon::parse($ordonnance->date_ordo)->format('Y-m-d')" required />
                <x-form-group name="notes" label="Notes (instructions générales)" type="textarea" :value="$ordonnance->notes" rows="3" />
            </div>

            <div class="mt-8 flex justify-end">
                <a href="{{ route('consultations.show', $consultation) }}" class="bg-neutral-200 text-neutral-800 px-4 py-2 rounded-md hover:bg-neutral-300 transition mr-4">Annuler</a>
                <button type="submit" class="bg-primary-600 text-white px-4 py-2 rounded-md hover:bg-primary-700 transition">Mettre à jour l'Ordonnance</button>
            </div>
        </form>
    </div>
</x-app-layout>
