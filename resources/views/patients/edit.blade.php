<x-app-layout>
    <x-slot name="title">
        Modifier le Patient
    </x-slot>

    <h1 class="text-2xl font-bold text-neutral-800 mb-6">Modifier les informations de {{ $patient->prenom }} {{ $patient->nom }}</h1>

    <div class="bg-white p-8 rounded-lg shadow-md max-w-2xl mx-auto">
        <form action="{{ route('patients.update', $patient) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <x-form-group type="text" name="nom" label="Nom" :value="$patient->nom" required />
                <x-form-group type="text" name="prenom" label="Prénom" :value="$patient->prenom" required />
                <x-form-group type="email" name="email" label="Email" :value="$patient->email" class="md:col-span-2" />
                <x-form-group type="tel" name="telephone" label="Téléphone" :value="$patient->telephone" />
                <x-form-group type="date" name="date_naissance" label="Date de Naissance" :value="$patient->date_naissance" />

                <x-form-group
                    type="select"
                    name="sexe"
                    label="Sexe"
                    :value="$patient->sexe"
                    :options="['M' => 'Masculin', 'F' => 'Féminin', 'Autre' => 'Autre']"
                >
                    <option value="">Choisir...</option>
                </x-form-group>

                <x-form-group
                    type="select"
                    name="groupe_sanguin"
                    label="Groupe Sanguin"
                    :value="$patient->groupe_sanguin"
                    :options="['A+' => 'A+', 'A-' => 'A-', 'B+' => 'B+', 'B-' => 'B-', 'AB+' => 'AB+', 'AB-' => 'AB-', 'O+' => 'O+', 'O-' => 'O-']"
                >
                    <option value="">Choisir...</option>
                </x-form-group>

                <x-form-group type="textarea" name="adresse" label="Adresse" :value="$patient->adresse" class="md:col-span-2" />
                <x-form-group type="textarea" name="antecedents" label="Antécédents" :value="$patient->antecedents" rows="4" class="md:col-span-2" />
            </div>

            <div class="mt-8 flex justify-end">
                <a href="{{ route('patients.index') }}" class="bg-neutral-200 text-neutral-800 px-4 py-2 rounded-md hover:bg-neutral-300 transition mr-4">Annuler</a>
                <button type="submit" class="bg-primary-600 text-white px-4 py-2 rounded-md hover:bg-primary-700 transition">Mettre à jour</button>
            </div>
        </form>
    </div>

    </x-app-layout>
