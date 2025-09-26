<x-app-layout>
    <x-slot name="title">
        Modifier la Prescription
    </x-slot>

    <h1 class="text-2xl font-bold text-neutral-800 mb-6">Modifier la prescription pour {{ $medicament->nom }}</h1>
    <p class="text-neutral-600 mb-4">Ordonnance du {{ \Carbon\Carbon::parse($ordonnance->date_ordo)->format('d/m/Y') }}</p>

    <div class="bg-white p-8 rounded-lg shadow-md max-w-2xl mx-auto">
        <form action="{{ route('ordonnances.medicaments.update', [$consultation, $ordonnance, $medicament]) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="space-y-6">
                <div>
                    <label for="posologie" class="block text-sm font-medium text-neutral-700">Posologie</label>
                    <input type="text" name="posologie" id="posologie" value="{{ old('posologie', $pivot->posologie) }}" class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                </div>
                <div>
                    <label for="duree" class="block text-sm font-medium text-neutral-700">Durée</label>
                    <input type="text" name="duree" id="duree" value="{{ old('duree', $pivot->duree) }}" class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                </div>
                <div>
                    <label for="instructions" class="block text-sm font-medium text-neutral-700">Instructions</label>
                    <textarea name="instructions" id="instructions" rows="3" class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                        {{ old('instructions', $pivot->instructions ?? '') dd($pivot->instructions)}}</textarea>
                </div>
            </div>

            <div class="mt-8 flex justify-end">
                <a href="{{ route('consultations.ordonnances.show', [$consultation, $ordonnance]) }}" class="bg-neutral-200 text-neutral-800 px-4 py-2 rounded-md hover:bg-neutral-300 transition mr-4">Annuler</a>
                <button type="submit" class="bg-primary-600 text-white px-4 py-2 rounded-md hover:bg-primary-700 transition">Mettre à jour la Prescription</button>
            </div>
        </form>
    </div>
</x-app-layout>
