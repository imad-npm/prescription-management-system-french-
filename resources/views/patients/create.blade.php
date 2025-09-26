<x-app-layout>
    <x-slot name="title">
        Ajouter un Patient
    </x-slot>

    <h1 class="text-2xl font-bold text-neutral-800 mb-6">Ajouter un nouveau patient</h1>

    <div class="bg-white p-8 rounded-lg shadow-md max-w-2xl mx-auto">
        <form action="{{ route('patients.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <x-form-group type="text" name="nom" label="Nom" required />
                <x-form-group type="text" name="prenom" label="Prénom" required />
                <x-form-group type="email" name="email" label="Email" class="md:col-span-2" />
                <x-form-group type="tel" name="telephone" label="Téléphone" />
                <x-form-group type="date" name="date_naissance" label="Date de Naissance" />

                <x-form-group
                    type="select"
                    name="sexe"
                    label="Sexe"
                    :options="['M' => 'Masculin', 'F' => 'Féminin', 'Autre' => 'Autre']"
                >
                    <option value="">Choisir...</option>
                </x-form-group>

                <x-form-group
                    type="select"
                    name="groupe_sanguin"
                    label="Groupe Sanguin"
                    :options="['A+' => 'A+', 'A-' => 'A-', 'B+' => 'B+', 'B-' => 'B-', 'AB+' => 'AB+', 'AB-' => 'AB-', 'O+' => 'O+', 'O-' => 'O-']"
                >
                    <option value="">Choisir...</option>
                </x-form-group>

                <x-form-group type="textarea" name="adresse" label="Adresse" class="md:col-span-2" />
                <x-form-group type="textarea" name="antecedents" label="Antécédents" rows="4" class="md:col-span-2" />
            </div>

            <div class="mt-8 flex justify-end">
                <a href="{{ route('patients.index') }}" class="bg-neutral-200 text-neutral-800 px-4 py-2 rounded-md hover:bg-neutral-300 transition mr-4">Annuler</a>
                <button type="submit" class="bg-primary-600 text-white px-4 py-2 rounded-md hover:bg-primary-700 transition">Enregistrer</button>
            </div>
        </form>
    </div>

    </x-app-layout>
