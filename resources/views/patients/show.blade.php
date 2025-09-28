<x-app-layout>
    <x-slot name="title">
        Fiche Patient - {{ $patient->prenom }} {{ $patient->nom }}
    </x-slot>

    <div class="flex justify-between items-center mb-6">
        <a href="{{ route('patients.index') }}" class="text-primary-600 hover:text-primary-800 transition-colors duration-300">&larr; Retour à la liste</a>
        <div>
            <a href="{{ route('patients.edit', $patient) }}" class="bg-secondary-500 text-white px-4 py-2 rounded-md hover:bg-secondary-600 transition">Modifier</a>
            <a href="{{ route('patients.history', $patient) }}" class="bg-neutral-600 text-white px-4 py-2 rounded-md hover:bg-neutral-700 transition ml-2">Historique Complet</a>
            <form action="{{ route('patients.destroy', $patient) }}" method="POST" class="inline-block" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce patient ? Cela supprimera également toutes les consultations et ordonnances associées.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 transition ml-2">Supprimer</button>
            </form>
        </div>
    </div>

    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <div class="bg-primary-700 p-6">
            <h1 class="text-3xl font-bold text-white">{{ $patient->prenom }} {{ $patient->nom }}</h1>
            <p class="text-primary-200 mt-1">{{ $patient->email }}</p>
        </div>

        <div class="p-6 md:p-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="md:col-span-1">
                    <h2 class="text-lg font-semibold text-neutral-800 border-b pb-2 mb-4">Informations Personnelles</h2>
                    <dl class="space-y-4">
                        <div>
                            <dt class="text-sm font-medium text-neutral-500">Téléphone</dt>
                            <dd class="mt-1 text-sm text-neutral-900">{{ $patient->telephone ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-neutral-500">Date de Naissance</dt>
                            <dd class="mt-1 text-sm text-neutral-900">{{ $patient->date_naissance ? \Carbon\Carbon::parse($patient->date_naissance)->format('d/m/Y') : 'N/A' }} ({{ $patient->date_naissance ? \Carbon\Carbon::parse($patient->date_naissance)->age : 'N/A' }} ans)</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-neutral-500">Sexe</dt>
                            <dd class="mt-1 text-sm text-neutral-900">{{ $patient->sexe ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-neutral-500">Groupe Sanguin</dt>
                            <dd class="mt-1 text-sm font-bold text-red-600">{{ $patient->groupe_sanguin ?? 'N/A' }}</dd>
                        </div>
                    </dl>
                </div>
                <div class="md:col-span-2">
                    <h2 class="text-lg font-semibold text-neutral-800 border-b pb-2 mb-4">Dossier Médical</h2>
                    <div class="space-y-6">
                        <div>
                            <h3 class="text-md font-semibold text-neutral-700">Adresse</h3>
                            <p class="mt-1 text-sm text-neutral-900 whitespace-pre-wrap">{{ $patient->adresse ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <h3 class="text-md font-semibold text-neutral-700">Antécédents</h3>
                            <p class="mt-1 text-sm text-neutral-900 whitespace-pre-wrap">{{ $patient->antecedents ?? 'Aucun antécédent enregistré.' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-8">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-2xl font-bold text-neutral-800">Historique des Consultations</h2>
            <a href="{{ route('consultations.create', ['patient_id' => $patient->id]) }}" class="bg-primary-600 text-white px-4 py-2 rounded-md hover:bg-primary-700 transition">+ Nouvelle Consultation</a>
        </div>
        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <table class="min-w-full divide-y divide-neutral-200">
                <thead class="bg-neutral-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-neutral-500 uppercase tracking-wider">Date</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-neutral-500 uppercase tracking-wider">Motif</th>
                        <th scope="col" class="relative px-6 py-3">
                            <span class="sr-only">Actions</span>
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-neutral-200">
                    @forelse ($patient->consultations as $consultation)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-neutral-900">{{ \Carbon\Carbon::parse($consultation->date_consultation)->format('d/m/Y à H:i') }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-neutral-900 max-w-xs truncate">{{ $consultation->motif }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <a href="{{ route('consultations.show', $consultation) }}" class="text-primary-600 hover:text-primary-900">Voir les détails</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-4 whitespace-nowrap text-center text-sm text-neutral-500">Aucune consultation pour ce patient.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</x-app-layout>
