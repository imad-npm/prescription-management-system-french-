<x-app-layout>
    <x-slot name="title">
        Consultation du {{ \Carbon\Carbon::parse($consultation->date_consultation)->format('d/m/Y') }} –
        Patient : {{ $consultation->patient->prenom }} {{ $consultation->patient->nom }}
    </x-slot>

    <!-- Header Section -->
    <div class="mb-8 pb-4 border-b border-neutral-200 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <h1 class="text-4xl font-extrabold text-neutral-900 tracking-tight">
                Consultation – {{ \Carbon\Carbon::parse($consultation->date_consultation)->format('d/m/Y à H:i') }}
            </h1>
            <div class="mt-3 flex items-center flex-wrap gap-2 text-lg text-neutral-700">
                <span class="font-semibold">Patient :</span>
                <a href="{{ route('patients.show', $consultation->patient) }}"
                   class="text-primary-600 hover:text-primary-800 hover:underline font-semibold">
                    {{ $consultation->patient->prenom }} {{ $consultation->patient->nom }}
                </a>
                @if($consultation->patient->age ?? false)
                    <span class="inline-flex items-center rounded-full bg-neutral-100 px-2.5 py-0.5 text-sm font-medium text-neutral-800">
                        {{ $consultation->patient->age }} ans
                    </span>
                @endif
                @if($consultation->patient->gender ?? false)
                    <span class="inline-flex items-center rounded-full bg-neutral-100 px-2.5 py-0.5 text-sm font-medium text-neutral-800">
                        {{ $consultation->patient->gender == 'male' ? 'Homme' : 'Femme' }}
                    </span>
                @endif
                @if($consultation->patient->dossier_id ?? false)
                    <span class="inline-flex items-center rounded-full bg-neutral-100 px-2.5 py-0.5 text-sm font-medium text-neutral-800">
                        Dossier #{{ $consultation->patient->dossier_id }}
                    </span>
                @endif
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row gap-3">
            <a href="{{ route('consultations.edit', $consultation) }}"
               class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition ease-in-out duration-150">
                Modifier
            </a>

            <form action="{{ route('consultations.destroy', $consultation) }}" method="POST"
                  onsubmit="return confirm('Supprimer cette consultation et toutes ses ordonnances ?');">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-red-700 bg-red-100 hover:bg-red-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition ease-in-out duration-150">
                     Supprimer
                </button>
            </form>
        </div>
    </div>

    <!-- Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Consultation Details -->
        <div class="lg:col-span-2 space-y-6">
            <x-card class="p-6">
                <h2 class="text-xl font-bold text-neutral-800 mb-4">Détails de la Consultation</h2>
                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-start">
                        <dt class="text-sm font-medium text-neutral-500 md:col-span-1 flex items-center">
                            <span class="h-2 w-2 rounded-full bg-primary-500 mr-2"></span> Motif
                        </dt>
                        <dd class="text-base text-neutral-900 md:col-span-3">
                            {{ $consultation->motif ?? '—' }}
                        </dd>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-start">
                        <dt class="text-sm font-medium text-neutral-500 md:col-span-1 flex items-center">
                            <span class="h-2 w-2 rounded-full bg-primary-500 mr-2"></span> Diagnostic
                        </dt>
                        <dd class="text-base text-neutral-900 md:col-span-3 whitespace-pre-wrap">
                            {{ $consultation->diagnostic ?? '—' }}
                        </dd>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-start">
                        <dt class="text-sm font-medium text-neutral-500 md:col-span-1 flex items-center">
                            <span class="h-2 w-2 rounded-full bg-primary-500 mr-2"></span> Notes
                        </dt>
                        <dd class="text-base text-neutral-900 md:col-span-3 whitespace-pre-wrap">
                            {{ $consultation->notes ?? 'Aucune note' }}
                        </dd>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-start">
                        <dt class="text-sm font-medium text-neutral-500 md:col-span-1 flex items-center">
                            <span class="h-2 w-2 rounded-full bg-primary-500 mr-2"></span> Prix
                        </dt>
                        <dd class="text-base text-neutral-900 md:col-span-3 whitespace-pre-wrap">
                            {{ number_format($consultation->prix, 2, ',', ' ') }} DA
                        </dd>
                    </div>
                </div>
            </x-card>
        </div>

        <!-- Ordonnances -->
        <div class="lg:col-span-1">
            <x-card class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-bold text-neutral-800">Ordonnances</h2>
                    <a href="{{ route('consultations.ordonnances.create', $consultation) }}"
                       class="inline-flex items-center px-3 py-1.5 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition ease-in-out duration-150">
                       Nouvelle
                    </a>
                </div>

                <div class="space-y-4">
                    @forelse ($consultation->ordonnances as $ordonnance)
                        <div class="p-4 bg-white border border-neutral-200 rounded-lg shadow-sm hover:shadow-md transition-all duration-200 ease-in-out">
                            <div class="flex justify-between items-center">
                                <div>
                                    <p class="font-medium text-neutral-900">Ordonnance du {{ \Carbon\Carbon::parse($ordonnance->date_ordo)->format('d/m/Y') }}</p>
                                    <p class="text-sm text-neutral-600 mt-1">
                                        {{ $ordonnance->medicaments->count() }} médicament(s)
                                    </p>
                                </div>
                                <a href="{{ route('consultations.ordonnances.show', [$consultation, $ordonnance]) }}"
                                   class="text-primary-600 hover:text-primary-800 text-sm font-medium flex items-center gap-1">
                                    Voir <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4"><path fill-rule="evenodd" d="M8.22 5.22a.75.75 0 0 1 1.06 0l4.25 4.25a.75.75 0 0 1 0 1.06l-4.25 4.25a.75.75 0 0 1-1.06-1.06L11.94 10 8.22 6.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" /></svg>
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-neutral-500 italic p-6 border border-dashed border-neutral-300 rounded-lg">
                            Aucune ordonnance enregistrée pour cette consultation.
                        </div>
                    @endforelse
                </div>
            </x-card>
        </div>
    </div>

    <!-- Navigation patient -->
    <div class="mt-8">
        <x-card class="p-6">
            <h2 class="text-xl font-bold text-neutral-800 mb-4">Navigation Patient</h2>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('patients.show', $consultation->patient) }}"
                   class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-primary-700 bg-primary-100 hover:bg-primary-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition ease-in-out duration-150">
                     Voir fiche patient
                </a>
                <a href="{{ route('consultations.index', ['patient_id' => $consultation->patient->id]) }}"
                   class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-primary-700 bg-primary-100 hover:bg-primary-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition ease-in-out duration-150">
                    Historique des consultations
                </a>
            </div>
        </x-card>
    </div>
</x-app-layout>
