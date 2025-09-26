<x-app-layout>
    <x-slot name="title">
        Ajouter un Médicament
    </x-slot>

    <h1 class="text-2xl font-bold text-neutral-800 mb-6">Ajouter un nouveau médicament</h1>

    <div class="bg-white p-8 rounded-lg shadow-md max-w-2xl mx-auto">
        <form action="{{ route('medicaments.store') }}" method="POST">
            @csrf
            <div class="space-y-6">
                <x-form-group type="text" name="nom" label="Nom du médicament" required />
                <x-form-group type="textarea" name="description" label="Description" />
                <x-form-group type="text" name="forme" label="Forme (ex: Comprimé, Sirop, Crème)" />
                <x-form-group type="text" name="dosage" label="Dosage (ex: 500mg, 10ml)" />
            </div>

            <div class="mt-8 flex justify-end">
                <a href="{{ route('medicaments.index') }}" class="bg-neutral-200 text-neutral-800 px-4 py-2 rounded-md hover:bg-neutral-300 transition mr-4">Annuler</a>
                <button type="submit" class="bg-primary-600 text-white px-4 py-2 rounded-md hover:bg-primary-700 transition">Enregistrer le Médicament</button>
            </div>
        </form>
    </div>
</x-app-layout>
