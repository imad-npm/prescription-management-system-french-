<x-app-layout>
    <x-slot name="title">
        Informations du Médecin
    </x-slot>

    <h1 class="text-2xl font-bold text-neutral-800 mb-6">Informations du Médecin</h1>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <div class="bg-white p-8 rounded-lg shadow-md max-w-2xl mx-auto">
        <form action="{{ route('doctor.update') }}" method="POST">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <x-form-group
                    name="name"
                    label="Nom Complet"
                    type="text"
                    :value="$doctor->name"
                    required
                />

                <x-form-group
                    name="email"
                    label="Email"
                    type="email"
                    :value="$doctor->email"
                    required
                />

                <x-form-group
                    name="tel"
                    label="Téléphone"
                    type="tel"
                    :value="$doctor->tel"
                />

                <x-form-group
                    name="prix_consultation"
                    label="Prix par Consultation (en €)"
                    type="number"
                    :value="$doctor->prix_consultation"
                    step="0.01"
                />

                <x-form-group
                    name="address"
                    label="Adresse"
                    type="textarea"
                    :value="$doctor->address"
                    class="md:col-span-2"
                />
            </div>

            <div class="mt-8 flex justify-end">
                <button type="submit" class="bg-primary-600 text-white px-4 py-2 rounded-md hover:bg-primary-700 transition">Mettre à jour</button>
            </div>
        </form>
    </div>
</x-app-layout>