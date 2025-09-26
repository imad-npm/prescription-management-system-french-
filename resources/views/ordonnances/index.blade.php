<x-app-layout>
    <x-slot name="title">
        Liste des Ordonnances
    </x-slot>

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-neutral-800">Gestion des Ordonnances</h1>
        <x-action-button type="link" :href="route('consultations.create')" color="primary" text="+ Ajouter une Ordonnance (Sélectionner Consultation)" />
    </div>

    <x-search-bar
        :action="route('ordonnances.index')"
        placeholder="Rechercher une ordonnance (patient, date YYYY-MM-DD, médicament)..."
    />

    <x-card>
        <x-table>
            <x-slot name="head">
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-neutral-500 uppercase tracking-wider">ID</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-neutral-500 uppercase tracking-wider">Patient</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-neutral-500 uppercase tracking-wider">Date</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-neutral-500 uppercase tracking-wider">Actions</th>
            </x-slot>
            <x-slot name="body">
                @forelse ($ordonnances as $ordonnance)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $ordonnance->id }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $ordonnance->consultation->patient->prenom }} {{ $ordonnance->consultation->patient->nom }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ \Carbon\Carbon::parse($ordonnance->date_ordo)->format('d/m/Y') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <x-action-button type="link" :href="route('consultations.ordonnances.show', [$ordonnance->consultation, $ordonnance])" color="primary" text="Voir" class="text-primary-600 hover:text-primary-900" />
                            <x-action-button type="link" :href="route('consultations.ordonnances.edit', [$ordonnance->consultation, $ordonnance])" color="indigo" text="Modifier" ml="ml-4" class="text-indigo-600 hover:text-indigo-900" />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-4 whitespace-nowrap text-center text-sm text-neutral-500">Aucune ordonnance trouvée.</td>
                    </tr>
                @endforelse
            </x-slot>
        </x-table>
        <div class="mt-4">
            {{ $ordonnances->links() }}
        </div>
    </x-card>
</x-app-layout>
