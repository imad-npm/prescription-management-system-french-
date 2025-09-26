<x-app-layout>
    <x-slot name="title">
        Modifier le Médicament
    </x-slot>

    <h1 class="text-2xl font-bold text-neutral-800 mb-6">Modifier le médicament: {{ $medicament->nom }}</h1>

    <div class="bg-white p-8 rounded-lg shadow-md max-w-2xl mx-auto">
        <form action="{{ route('medicaments.update', $medicament) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="space-y-6">
                <x-form-group type="text" name="nom" label="Nom du médicament" :value="$medicament->nom" required />
                <x-form-group type="textarea" name="description" label="Description" :value="$medicament->description" />
                <x-form-group type="text" name="forme" label="Forme (ex: Comprimé, Sirop, Crème)" :value="$medicament->forme" />
                <x-form-group type="text" name="dosage" label="Dosage (ex: 500mg, 10ml)" :value="$medicament->dosage" />
            </div>

            <div class="mt-8 flex justify-end">
                <a href="{{ route('medicaments.show', $medicament) }}" class="bg-neutral-200 text-neutral-800 px-4 py-2 rounded-md hover:bg-neutral-300 transition mr-4">Annuler</a>
                <button type="submit" class="bg-primary-600 text-white px-4 py-2 rounded-md hover:bg-primary-700 transition">Mettre à jour le Médicament</button>
            </div>
        </form>
    </div>
</x-app-layout>