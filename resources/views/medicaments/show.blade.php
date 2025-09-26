<x-app-layout>
    <x-slot name="title">
        Détails Médicament - {{ $medicament->nom }}
    </x-slot>

    <div class="flex justify-between items-center mb-6">
        <a href="{{ route('medicaments.index') }}" class="text-primary-600 hover:text-primary-800 transition-colors duration-300">&larr; Retour à la liste</a>
        <div>
            <a href="{{ route('medicaments.edit', $medicament) }}" class="bg-secondary-500 text-white px-4 py-2 rounded-md hover:bg-secondary-600 transition">Modifier</a>
            <form action="{{ route('medicaments.destroy', $medicament) }}" method="POST" class="inline-block ml-2" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce médicament ?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 transition">Supprimer</button>
            </form>
        </div>
    </div>

    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <div class="bg-primary-700 p-6">
            <h1 class="text-3xl font-bold text-white">{{ $medicament->nom }}</h1>
            <p class="text-primary-200 mt-1">{{ $medicament->forme ?? 'N/A' }} - {{ $medicament->dosage ?? 'N/A' }}</p>
        </div>

        <div class="p-6 md:p-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h2 class="text-lg font-semibold text-neutral-800 border-b pb-2 mb-4">Informations Générales</h2>
                    <dl class="space-y-4">
                        <div>
                            <dt class="text-sm font-medium text-neutral-500">Description</dt>
                            <dd class="mt-1 text-sm text-neutral-900 whitespace-pre-wrap">{{ $medicament->description ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-neutral-500">Forme</dt>
                            <dd class="mt-1 text-sm text-neutral-900">{{ $medicament->forme ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-neutral-500">Dosage</dt>
                            <dd class="mt-1 text-sm text-neutral-900">{{ $medicament->dosage ?? 'N/A' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
