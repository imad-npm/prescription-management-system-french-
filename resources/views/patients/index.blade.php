<x-app-layout>
    <x-slot name="title">
        Liste des Patients
    </x-slot>

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-neutral-800">Gestion des Patients</h1>
        <x-action-button type="link" :href="route('patients.create')" color="primary" text="+ Ajouter un Patient" />
    </div>

    <div class="mb-4">
        <form id="combined-filter-form" action="{{ route('patients.index') }}" method="GET" class="flex items-end space-x-2">
            <div class="flex-grow">
                <x-search-input name="search" :placeholder="'Rechercher un patient...'" :value="request('search')" />
            </div>
            <x-form-group type="date" name="date_naissance" label="Date de Naissance" :value="request('date_naissance')" class="flex-shrink-0" />
            <button type="submit" class="bg-primary-600 text-white px-4 py-2 rounded-md hover:bg-primary-700 transition">Rechercher</button>
            @if(request('search') || request('date_naissance'))
                <a href="{{ route('patients.index', request()->except(['search', 'date_naissance'])) }}" class="text-neutral-500 hover:text-neutral-700 px-4 py-2">Effacer</a>
            @endif
        </form>
    </div>

    <x-card>
        <x-table>
            <x-slot name="head">
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-neutral-500 uppercase tracking-wider">Nom Complet</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-neutral-500 uppercase tracking-wider">Email</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-neutral-500 uppercase tracking-wider">Téléphone</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-neutral-500 uppercase tracking-wider">Date de Naissance</th>
                <th scope="col" class="relative px-6 py-3">
                    <span class="sr-only">Actions</span>
                </th>
            </x-slot>
            <x-slot name="body">
                @forelse ($patients as $patient)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-neutral-900">{{ $patient->prenom }} {{ $patient->nom }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-neutral-500">{{ $patient->email }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-neutral-500">{{ $patient->telephone }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-neutral-500">{{ $patient->date_naissance ? \Carbon\Carbon::parse($patient->date_naissance)->format('d/m/Y') : '' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <x-action-button type="link" :href="route('patients.show', $patient)" color="primary" text="Voir" class="text-primary-600 hover:text-primary-900" />
                            <x-action-button type="link" :href="route('patients.edit', $patient)" color="secondary" text="Modifier" ml="ml-4" class="text-secondary-600 hover:text-secondary-900" />
                            <x-action-button type="form-button" :href="route('patients.destroy', $patient)" method="DELETE" color="red" text="Supprimer" ml="ml-4" confirm="Êtes-vous sûr de vouloir supprimer ce patient ?" class="text-red-600 hover:text-red-900" />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 whitespace-nowrap text-center text-sm text-neutral-500">Aucun patient trouvé.</td>
                    </tr>
                @endforelse
            </x-slot>
        </x-table>
    </x-card>

    </x-app-layout>
