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
            <form action="{{ route('consultations.ordonnances.store', $consultation) }}" method="POST" class="space-y-8">
                @csrf

                {{-- Ordonnance Details --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <x-form-group
                        name="date_ordo"
                        label="Date de l'ordonnance"
                        type="date"
                        value="{{ old('date_ordo', now()->format('Y-m-d')) }}"
                        required="true"
                    />
                    <x-form-group
                        name="notes"
                        label="Notes (instructions générales)"
                        type="textarea"
                        value="{{ old('notes') }}"
                    />
                    <x-form-group
                        name="ordonnance_template_id"
                        label="Utiliser un modèle d'ordonnance"
                        type="select"
                        :options="$templates->pluck('name', 'id')->prepend('-- Aucun modèle --', '')->all()"
                        value="{{ old('ordonnance_template_id') }}"
                    />
                </div>

                {{-- Final Submit Button --}}
                <div class="mt-8 flex justify-end border-t border-neutral-200 pt-6">
                    <x-action-button type="submit" color="primary" text="Créer l'Ordonnance" />
                </div>
            </form>
        </div>
    </div>
</x-app-layout>