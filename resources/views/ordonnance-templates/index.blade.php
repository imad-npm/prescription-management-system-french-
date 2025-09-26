<x-app-layout>
    <x-slot name="title">
        Modèles d'Ordonnances
    </x-slot>

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-neutral-800">Gérer les Modèles d'Ordonnances</h1>
        <x-action-button type="link" :href="route('ordonnance-templates.create')" color="primary" text="+ Créer un modèle" />
    </div>

    <x-card>
        <x-table>
            <x-slot name="head">
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-neutral-500 uppercase tracking-wider">Nom</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-neutral-500 uppercase tracking-wider">Description</th>
                <th scope="col" class="relative px-6 py-3">
                    <span class="sr-only">Actions</span>
                </th>
            </x-slot>
            <x-slot name="body">
                @forelse ($templates as $template)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-neutral-900">{{ $template->name }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-neutral-500">{{ Str::limit($template->description, 70) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <x-action-button type="link" :href="route('ordonnance-templates.edit', $template)" color="secondary" text="Modifier" />
                            <x-action-button type="form-button" :href="route('ordonnance-templates.destroy', $template)" method="DELETE" color="red" text="Supprimer" ml="ml-4" confirm="Êtes-vous sûr de vouloir supprimer ce modèle ?" />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-6 py-4 whitespace-nowrap text-center text-sm text-neutral-500">Aucun modèle trouvé.</td>
                    </tr>
                @endforelse
            </x-slot>
        </x-table>
    </x-card>
</x-app-layout>
