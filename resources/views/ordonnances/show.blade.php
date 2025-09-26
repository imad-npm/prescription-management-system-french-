<x-app-layout>
    <x-slot name="title">
        Détails Ordonnance - {{ \Carbon\Carbon::parse($ordonnance->date_ordo)->format('d/m/Y') }}
    </x-slot>

    <div class="flex justify-between items-center mb-6">
        <x-action-button type="link" :href="route('consultations.show', $consultation)" color="primary" text="&larr; Retour à la consultation" class="text-primary-600 hover:text-primary-800 transition-colors duration-300" />
        <div>
            <x-action-button type="link" :href="route('consultations.ordonnances.edit', [$consultation, $ordonnance])" color="secondary" text="Modifier" />
            <x-action-button type="link" :href="route('consultations.ordonnances.editMedicaments', [$consultation, $ordonnance])" color="blue" text="Modifier les médicaments" ml="ml-2" />
            <x-action-button type="link" :href="route('consultations.ordonnances.downloadPdf', [$consultation, $ordonnance])" color="purple" text="Télécharger PDF" ml="ml-2" />
            <x-action-button type="form-button" :href="route('consultations.ordonnances.destroy', [$consultation, $ordonnance])" method="DELETE" color="red" text="Supprimer" ml="ml-2" confirm="Êtes-vous sûr de vouloir supprimer cette ordonnance ? Cela supprimera également toutes les prescriptions de médicaments associées." />
        </div>
    </div>

    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <div class="bg-primary-700 p-6">
            <h1 class="text-3xl font-bold text-white">Ordonnance du {{ \Carbon\Carbon::parse($ordonnance->date_ordo)->format('d/m/Y') }}</h1>
            <p class="text-primary-200 mt-1">Consultation du {{ \Carbon\Carbon::parse($consultation->date_consultation)->format('d/m/Y à H:i') }} pour {{ $consultation->patient->prenom }} {{ $consultation->patient->nom }}</p>
        </div>

        <div class="p-6 md:p-8">
            <div class="mb-8">
                <h2 class="text-lg font-semibold text-neutral-800 border-b pb-2 mb-4">Détails de l'Ordonnance</h2>
                <dl class="space-y-4">
                    <div>
                        <dt class="text-sm font-medium text-neutral-500">Date de l'ordonnance</dt>
                        <dd class="mt-1 text-sm text-neutral-900">{{ \Carbon\Carbon::parse($ordonnance->date_ordo)->format('d/m/Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-neutral-500">Notes générales</dt>
                        <dd class="mt-1 text-sm text-neutral-900 whitespace-pre-wrap">{{ $ordonnance->notes ?? 'N/A' }}</dd>
                    </div>
                </dl>
            </div>

            <div>
                <h2 class="text-lg font-semibold text-neutral-800 border-b pb-2 mb-4">Médicaments Prescrits</h2>
                
                <div class="bg-white shadow-md rounded-lg overflow-hidden">
                    <table class="min-w-full divide-y divide-neutral-200">
                        <thead class="bg-neutral-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-neutral-500 uppercase tracking-wider">Médicament</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-neutral-500 uppercase tracking-wider">Posologie</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-neutral-500 uppercase tracking-wider">Durée</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-neutral-500 uppercase tracking-wider">Instructions</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-neutral-500 uppercase tracking-wider">Quantité</th>
                                <th scope="col" class="relative px-6 py-3">
                                    <span class="sr-only">Actions</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-neutral-200">
                            @forelse ($ordonnance->medicaments as $medicament)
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
                                        <!-- Actions for medicaments removed to avoid RouteNotFoundException -->
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-4 whitespace-nowrap text-center text-sm text-neutral-500">Aucun médicament prescrit pour cette ordonnance.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
