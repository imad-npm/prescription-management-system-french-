<x-app-layout>
    <x-slot name="title">
        Liste des Médicaments
    </x-slot>

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-neutral-800">Gestion des Médicaments</h1>
        <a href="{{ route('medicaments.create') }}" class="bg-primary-600 text-white px-4 py-2 rounded-md hover:bg-primary-700 transition">+ Ajouter un Médicament</a>
    </div>

    <x-search-bar
        :action="route('medicaments.index')"
        placeholder="Rechercher un médicament (nom, forme, dosage)..."
    />

    <x-card>
        <x-table>
            <x-slot name="head">
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-neutral-500 uppercase tracking-wider">Nom</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-neutral-500 uppercase tracking-wider">Forme</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-neutral-500 uppercase tracking-wider">Dosage</th>
                <th scope="col" class="relative px-6 py-3">
                    <span class="sr-only">Actions</span>
                </th>
            </x-slot>
            <x-slot name="body">
                @forelse ($medicaments as $medicament)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap max-w-xs truncate">
                            <div class="text-sm font-medium text-neutral-900">{{ $medicament->nom }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-neutral-500 max-w-xs truncate">{{ $medicament->forme ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-neutral-500 max-w-xs truncate">{{ $medicament->dosage ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <x-action-button type="link" :href="route('medicaments.show', $medicament)" color="primary" text="Voir" />
                            <x-action-button type="link" :href="route('medicaments.edit', $medicament)" color="secondary" text="Modifier" ml="ml-4" />
                            <x-action-button type="form-button" :href="route('medicaments.destroy', $medicament)" method="DELETE" color="red" text="Supprimer" ml="ml-4" confirm="Êtes-vous sûr de vouloir supprimer ce médicament ?" />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-4 whitespace-nowrap text-center text-sm text-neutral-500">Aucun médicament trouvé.</td>
                    </tr>
                @endforelse
            </x-slot>
        </x-table>
    </x-card>

    <div class="mt-6">
        {{ $medicaments->links() }}
    </div>
</x-app-layout>
