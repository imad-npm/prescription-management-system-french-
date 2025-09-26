<x-app-layout>
    <x-slot name="title">
        Liste des Consultations
    </x-slot>

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-neutral-800">Gestion des Consultations</h1>
        <x-action-button type="link" :href="route('consultations.create')" color="primary" text="+ Ajouter une Consultation" />
    </div>

    <div class="mb-4">
        <form action="{{ route('consultations.index') }}" method="GET" class="flex flex-wrap items-end gap-2">
            <div class="flex-grow">
                <x-search-input placeholder="Motif, nom patient..." />
            </div>
            <x-form-group name="start_date" label="Date de début" type="date" :value="request('start_date')" class="flex-shrink-0" />
            <x-form-group name="end_date" label="Date de fin" type="date" :value="request('end_date')" class="flex-shrink-0" />

            <button type="submit" class="bg-primary-600 text-white px-4 py-2 rounded-md hover:bg-primary-700 transition self-end">Rechercher</button>
            @if(request('search') || request('start_date') || request('end_date'))
                <a href="{{ route('consultations.index') }}" class="text-neutral-500 hover:text-neutral-700 self-end px-4 py-2">Effacer</a>
            @endif
        </form>
    </div>

    <x-card>
        <x-table>
            <x-slot name="head">
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-neutral-500 uppercase tracking-wider">ID</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-neutral-500 uppercase tracking-wider">Patient</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-neutral-500 uppercase tracking-wider">Date</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-neutral-500 uppercase tracking-wider">Motif</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-neutral-500 uppercase tracking-wider">Actions</th>
            </x-slot>
            <x-slot name="body">
                @forelse ($consultations as $consultation)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $consultation->id }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $consultation->patient->prenom }} {{ $consultation->patient->nom }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ \Carbon\Carbon::parse($consultation->date_consultation)->format('d/m/Y à H:i') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ Str::limit($consultation->motif, 50) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <x-action-button type="link" :href="route('consultations.show', $consultation)" color="primary" text="Voir" class="text-primary-600 hover:text-primary-900" />
                            <x-action-button type="link" :href="route('consultations.edit', $consultation)" color="indigo" text="Modifier" ml="ml-4" class="text-indigo-600 hover:text-indigo-900" />
                            <form action="{{ route('consultations.destroy', $consultation) }}" method="POST" class="inline-block ml-4" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette consultation ?');">
                                @csrf
                                @method('DELETE')
                                <x-action-button type="submit" color="red" text="Supprimer" class="text-red-600 hover:text-red-900" />
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 whitespace-nowrap text-center text-sm text-neutral-500">Aucune consultation trouvée.</td>
                    </tr>
                @endforelse
            </x-slot>
        </x-table>
        <div class="mt-4">
            {{ $consultations->links() }}
        </div>
    </x-card>
</x-app-layout>
