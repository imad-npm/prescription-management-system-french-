<x-app-layout>
    <x-slot name="title">
        Détails du Modèle d'Ordonnance - {{ $ordonnanceTemplate->name }}
    </x-slot>

    <div class="flex justify-between items-center mb-6">
        <a href="{{ route('ordonnance-templates.index') }}" class="text-primary-600 hover:text-primary-800 transition-colors duration-300">&larr; Retour à la liste des modèles</a>
        <div>
            <x-action-button type="link" :href="route('ordonnance-templates.edit', $ordonnanceTemplate)" color="secondary" text="Modifier le modèle" />
            <x-action-button type="link" :href="route('ordonnance-templates.medicaments.index', $ordonnanceTemplate)" color="blue" text="Gérer les médicaments" ml="ml-2" />
            <x-action-button type="form-button" :href="route('ordonnance-templates.destroy', $ordonnanceTemplate)" method="DELETE" color="red" text="Supprimer" ml="ml-2" confirm="Êtes-vous sûr de vouloir supprimer ce modèle d'ordonnance ?" />
        </div>
    </div>

    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <div class="bg-primary-700 p-6">
            <h1 class="text-3xl font-bold text-white">Modèle d'Ordonnance: {{ $ordonnanceTemplate->name }}</h1>
            <p class="text-primary-200 mt-1">{{ $ordonnanceTemplate->description ?? 'Aucune description' }}</p>
        </div>

        <div class="p-6 md:p-8">
            <div class="mb-8">
                <h2 class="text-lg font-semibold text-neutral-800 border-b pb-2 mb-4">Détails du Modèle</h2>
                <dl class="space-y-4">
                    <div>
                        <dt class="text-sm font-medium text-neutral-500">Nom du modèle</dt>
                        <dd class="mt-1 text-sm text-neutral-900">{{ $ordonnanceTemplate->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-neutral-500">Description</dt>
                        <dd class="mt-1 text-sm text-neutral-900 whitespace-pre-wrap">{{ $ordonnanceTemplate->description ?? 'N/A' }}</dd>
                    </div>
                </dl>
            </div>

            <div>
                <h2 class="text-lg font-semibold text-neutral-800 border-b pb-2 mb-4">Médicaments du Modèle</h2>
                
                <div class="bg-white shadow-md rounded-lg overflow-hidden">
                    <table class="min-w-full divide-y divide-neutral-200">
                        <thead class="bg-neutral-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-neutral-500 uppercase tracking-wider">Médicament</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-neutral-500 uppercase tracking-wider">Posologie</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-neutral-500 uppercase tracking-wider">Durée</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-neutral-500 uppercase tracking-wider">Instructions</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-neutral-500 uppercase tracking-wider">Quantité</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-neutral-200">
                            @forelse ($ordonnanceTemplate->medicaments as $medicament)
                                <tr>
                                    <td class="px-6 py-4 text-left max-w-xs">
                                        <div class="text-sm font-medium text-neutral-900 truncate">{{ $medicament->nom }}</div>
                                        <div class="text-xs text-neutral-500 truncate">{{ $medicament->forme }} - {{ $medicament->dosage }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-left text-sm text-neutral-900 max-w-xs">{{ $medicament->pivot->posologie ?? '' }}</td>
                                    <td class="px-6 py-4 text-left text-sm text-neutral-900 max-w-xs">{{ $medicament->pivot->duree ?? '' }}</td>
                                    <td class="px-6 py-4 text-left text-sm text-neutral-900 max-w-xs">{{ $medicament->pivot->instructions ?? '' }}</td>
                                    <td class="px-6 py-4 text-left text-sm text-neutral-900 max-w-xs">{{ $medicament->pivot->quantite ?? '' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-4 whitespace-nowrap text-center text-sm text-neutral-500">Aucun médicament dans ce modèle.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>