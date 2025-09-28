<x-app-layout>
    <x-slot name="title">
        Médicaments du Modèle d'Ordonnance
    </x-slot>

    <div class="flex justify-between items-center mb-6">
        <a href="{{ route('ordonnance-templates.show', $ordonnanceTemplate) }}" class="text-primary-600 hover:text-primary-800 transition-colors duration-300">&larr; Retour au modèle</a>
    </div>

    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <div class="bg-primary-700 p-6">
            <h1 class="text-3xl font-bold text-white">Médicaments pour Modèle: {{ $ordonnanceTemplate->name }}</h1>
            <p class="text-primary-200 mt-1">{{ $ordonnanceTemplate->description ?? 'Aucune description' }}</p>
        </div>

        <div class="p-6 md:p-8">
            <div class="mb-8 flex justify-between items-center">
                <h2 class="text-lg font-semibold text-neutral-800 border-b pb-2 mb-4">Liste des Médicaments</h2>
                <x-action-button type="link" :href="route('ordonnance-templates.medicaments.create', $ordonnanceTemplate)" color="green" text="Ajouter un médicament" />
            </div>
                
                <x-card>
                    <x-table>
                        <x-slot name="head">
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-neutral-500 uppercase tracking-wider">Médicament</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-neutral-500 uppercase tracking-wider">Posologie</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-neutral-500 uppercase tracking-wider">Durée</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-neutral-500 uppercase tracking-wider">Instructions</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-neutral-500 uppercase tracking-wider">Quantité</th>
                            <th scope="col" class="relative px-6 py-3">
                                <span class="sr-only">Actions</span>
                            </th>
                        </x-slot>
                        <x-slot name="body">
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
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <x-action-button type="link" :href="route('ordonnance-templates.medicaments.edit', [$ordonnanceTemplate, $medicament])" color="blue" text="Modifier" />
                                        <x-action-button type="form-button" :href="route('ordonnance-templates.medicaments.destroy', [$ordonnanceTemplate, $medicament])" method="DELETE" color="red" text="Supprimer" ml="ml-2" confirm="Êtes-vous sûr de vouloir supprimer ce médicament du modèle ?" />
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-4 whitespace-nowrap text-center text-sm text-neutral-500">Aucun médicament dans ce modèle.</td>
                                </tr>
                            @endforelse
                        </x-slot>
                    </x-table>
                </x-card>
        </div>
    </div>
</x-app-layout>