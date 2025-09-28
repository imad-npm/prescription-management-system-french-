<x-app-layout>
    <x-slot name="title">
        Créer une nouvelle Ordonnance
    </x-slot>

    <div class="flex justify-between items-center mb-6">
        <a href="{{ route('consultations.show', $consultation) }}" class="text-primary-600 hover:text-primary-800 transition-colors duration-300">&larr; Retour à la consultation</a>
    </div>

    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <div class="bg-primary-700 p-6">
            <h1 class="text-3xl font-bold text-white">Nouvelle Ordonnance pour Consultation du {{ \Carbon\Carbon::parse($consultation->date_consultation)->format('d/m/Y à H:i') }}</h1>
            <p class="text-primary-200 mt-1">Patient: {{ $consultation->patient->prenom }} {{ $consultation->patient->nom }}</p>
        </div>

        <div class="p-6 md:p-8">
            <form action="{{ route('consultations.ordonnances.store', $consultation) }}" method="POST" class="space-y-8">
                @csrf

                {{-- Ordonnance Details --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <x-form-group
                        name="date_ordo"
                        label="Date de l'ordonnance"
                        type="date"
                        value="{{ old('date_ordo', now()->format('Y-m-d')) }}"
                        required="true"
                    />
                    <x-form-group
                        name="notes"
                        label="Notes (instructions générales)"
                        type="textarea"
                        value="{{ old('notes') }}"
                    />
                </div>

                {{-- Add Medicament Mini-Form --}}
                <div class="mt-6 p-6 border border-dashed border-neutral-300 rounded-lg">
                    <h4 class="text-lg font-semibold text-neutral-700 mb-4">Ajouter un médicament</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
                        <div class="lg:col-span-2">
                            <x-form-group
                                name="medicament_id"
                                label="Médicament"
                                type="select"
                                :options="$medicaments->pluck('nom', 'id')->prepend('-- Sélectionner --', '')->all()"
                                                                :searchable="true"
                            />
                        </div>
                        <x-form-group name="posologie" label="Posologie" type="text" />
                        <x-form-group name="duree" label="Durée" type="text" />
                        <x-form-group name="quantite" label="Quantité" type="text" value="1" />
                    </div>
                    <div class="mt-4">
                         <x-form-group name="instructions" label="Instructions" type="textarea" />
                    </div>
                    <div class="mt-4 text-right">
                        <x-action-button type="submit" name="add_medicament" value="1" color="secondary" text="Ajouter le Médicament" />
                    </div>
                </div>

                {{-- Medicaments added to session --}}
                @if(session($sessionKey) && count(session($sessionKey)) > 0)
                    <div class="mt-8">
                        <h4 class="text-lg font-semibold text-neutral-700 mb-3">Médicaments Prescrits</h4>
                        <div class="border border-neutral-200 rounded-lg overflow-hidden">
                            <table class="w-full">
                                <thead class="bg-neutral-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-neutral-500 uppercase tracking-wider">Médicament</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-neutral-500 uppercase tracking-wider">Posologie</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-neutral-500 uppercase tracking-wider">Durée</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-neutral-500 uppercase tracking-wider">Quantité</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-neutral-500 uppercase tracking-wider">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-neutral-200">
                                    @foreach(session($sessionKey) as $medicament)
                                        <tr class="hover:bg-neutral-50">
                                            <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-neutral-900">{{ $medicament['nom'] }}</td>
                                            <td class="px-4 py-4 whitespace-nowrap text-sm text-neutral-500">{{ $medicament['posologie'] ?: '-' }}</td>
                                            <td class="px-4 py-4 whitespace-nowrap text-sm text-neutral-500">{{ $medicament['duree'] ?: '-' }}</td>
                                            <td class="px-4 py-4 whitespace-nowrap text-sm text-neutral-500">{{ $medicament['quantite'] ?: '-' }}</td>
                                            <td class="px-4 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                <button type="submit" name="remove_medicament" value="{{ $medicament['id'] }}" class="text-red-600 hover:text-red-800 font-semibold">Retirer</button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif

                {{-- Final Submit Button --}}
                <div class="mt-8 flex justify-end border-t border-neutral-200 pt-6">
                    <x-action-button type="submit" color="primary" text="Créer l'Ordonnance" />
                </div>
            </form>
        </div>
    </div>
</x-app-layout>