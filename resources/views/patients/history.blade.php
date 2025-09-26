<x-app-layout>
    <x-slot name="title">
        Historique Complet - {{ $patient->prenom }} {{ $patient->nom }}
    </x-slot>

    <div class="flex justify-between items-center mb-6 print:hidden">
        <a href="{{ route('patients.show', $patient) }}" class="text-primary-600 hover:text-primary-800 transition-colors duration-300">&larr; Retour à la fiche patient</a>
        <button onclick="window.print()" class="bg-neutral-600 text-white px-4 py-2 rounded-md hover:bg-neutral-700 transition">Imprimer l'Historique</button>
    </div>

    <div class="bg-white shadow-lg rounded-lg overflow-hidden p-8 print:shadow-none print:rounded-none">
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-neutral-800 mb-2">Historique Médical Complet</h1>
            <h2 class="text-2xl text-primary-700">{{ $patient->prenom }} {{ $patient->nom }}</h2>
            <p class="text-neutral-600">Né(e) le {{ $patient->date_naissance ? \Carbon\Carbon::parse($patient->date_naissance)->format('d/m/Y') : 'N/A' }} ({{ $patient->date_naissance ? \Carbon\Carbon::parse($patient->date_naissance)->age : 'N/A' }} ans)</p>
        </div>

        <!-- Informations Personnelles -->
        <div class="mb-8">
            <h3 class="text-xl font-semibold text-neutral-800 border-b pb-2 mb-4">Informations Personnelles</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div><span class="font-medium">Email:</span> {{ $patient->email ?? 'N/A' }}</div>
                <div><span class="font-medium">Téléphone:</span> {{ $patient->telephone ?? 'N/A' }}</div>
                <div><span class="font-medium">Sexe:</span> {{ $patient->sexe ?? 'N/A' }}</div>
                <div><span class="font-medium">Groupe Sanguin:</span> <span class="font-bold text-red-600">{{ $patient->groupe_sanguin ?? 'N/A' }}</span></div>
                <div class="md:col-span-2"><span class="font-medium">Adresse:</span> {{ $patient->adresse ?? 'N/A' }}</div>
                <div class="md:col-span-2"><span class="font-medium">Antécédents:</span> {{ $patient->antecedents ?? 'Aucun antécédent enregistré.' }}</div>
            </div>
        </div>

        <!-- Historique des Consultations -->
        <div class="mb-8">
            <h3 class="text-xl font-semibold text-neutral-800 border-b pb-2 mb-4">Historique des Consultations</h3>
            @forelse ($patient->consultations as $consultation)
                <div class="border border-neutral-200 rounded-lg p-4 mb-4 bg-neutral-50">
                    <div class="flex justify-between items-center mb-2">
                        <h4 class="font-bold text-lg text-primary-700">Consultation du {{ \Carbon\Carbon::parse($consultation->date_consultation)->format('d/m/Y à H:i') }}</h4>
                        <a href="{{ route('consultations.show', $consultation) }}" class="text-sm text-primary-600 hover:underline print:hidden">Voir Détails</a>
                    </div>
                    <p><span class="font-medium">Motif:</span> {{ $consultation->motif ?? 'N/A' }}</p>
                    <p><span class="font-medium">Diagnostic:</span> {{ $consultation->diagnostic ?? 'N/A' }}</p>
                    <p><span class="font-medium">Notes:</span> {{ $consultation->notes ?? 'N/A' }}</p>

                    <!-- Ordonnances de cette consultation -->
                    @if ($consultation->ordonnances->count())
                        <div class="mt-4 border-t border-neutral-200 pt-4">
                            <h5 class="font-semibold text-neutral-700 mb-2">Ordonnances liées:</h5>
                            @foreach ($consultation->ordonnances as $ordonnance)
                                <div class="border border-neutral-100 rounded-md p-3 mb-3 bg-white">
                                    <div class="flex justify-between items-center mb-1">
                                        <h6 class="font-medium text-primary-600">Ordonnance du {{ \Carbon\Carbon::parse($ordonnance->date_ordo)->format('d/m/Y') }}</h6>
                                        <a href="{{ route('consultations.ordonnances.show', [$consultation, $ordonnance]) }}" class="text-xs text-primary-500 hover:underline print:hidden">Voir Ordonnance</a>
                                    </div>
                                    <p class="text-sm"><span class="font-medium">Notes générales:</span> {{ $ordonnance->notes ?? 'N/A' }}</p>

                                    <!-- Médicaments de cette ordonnance -->
                                    @if ($ordonnance->medicaments->count())
                                        <div class="mt-3 border-t border-neutral-100 pt-3">
                                            <h6 class="font-semibold text-neutral-600 mb-2">Médicaments Prescrits:</h6>
                                            <ul class="list-disc pl-5 text-sm space-y-1">
                                                @foreach ($ordonnance->medicaments as $medicament)
                                                    <li>
                                                        <span class="font-medium">{{ $medicament->nom }}</span> ({{ $medicament->forme }} - {{ $medicament->dosage }})
                                                        <br>
                                                        Posologie: {{ $medicament->pivot->posologie ?? 'N/A' }}
                                                        Durée: {{ $medicament->pivot->duree ?? 'N/A' }}
                                                        Instructions: {{ $medicament->pivot->instructions ?? 'N/A' }}
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @else
                                        <p class="text-sm text-neutral-500 mt-2">Aucun médicament prescrit pour cette ordonnance.</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-neutral-500 mt-2">Aucune ordonnance liée à cette consultation.</p>
                    @endif
                </div>
            @empty
                <p class="text-neutral-500">Aucune consultation enregistrée pour ce patient.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>
