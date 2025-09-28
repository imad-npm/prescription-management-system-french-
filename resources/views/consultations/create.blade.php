<x-app-layout>
    <x-slot name="title">
        Nouvelle Consultation
    </x-slot>

    <h1 class="text-2xl font-bold text-neutral-800 mb-6">Créer une Nouvelle Consultation</h1>

    <div class="bg-white p-8 rounded-lg shadow-md max-w-2xl mx-auto">
        <form action="{{ route('consultations.store') }}" method="POST">
            @csrf
            <div class="space-y-6">
                <x-form-group name="patient_id" label="Patient" type="select" :options="$patients->pluck('full_name', 'id')->toArray()" :searchable="true" required>
                    <option value="">Sélectionner un patient</option>
                </x-form-group>

                <x-form-group name="date_consultation" label="Date de la consultation" type="datetime-local" :value="now()->format('Y-m-d\TH:i')" required />

                <x-form-group name="motif" label="Motif de la consultation" type="text" required />

                <x-form-group name="diagnostic" label="Diagnostic" type="textarea" rows="4" />

                <x-form-group name="notes" label="Notes supplémentaires" type="textarea" rows="3" />

                <x-form-group name="prix" label="Prix de la consultation (en €)" type="number" step="0.01" :value="$defaultPrice" />
            </div>

            <div class="mt-8 flex justify-end">
                <a href="{{ route('consultations.index') }}" class="bg-neutral-200 text-neutral-800 px-4 py-2 rounded-md hover:bg-neutral-300 transition mr-4">Annuler</a>
                <button type="submit" class="bg-primary-600 text-white px-4 py-2 rounded-md hover:bg-primary-700 transition">Enregistrer la Consultation</button>
            </div>
        </form>
    </div>
</x-app-layout>