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
                <!-- Nom -->
                <div>
                    <label for="name" class="block text-sm font-medium text-neutral-700">Nom Complet</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $doctor->name) }}" required class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-neutral-700">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $doctor->email) }}" required class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                </div>

                <!-- Téléphone -->
                <div>
                    <label for="tel" class="block text-sm font-medium text-neutral-700">Téléphone</label>
                    <input type="tel" name="tel" id="tel" value="{{ old('tel', $doctor->tel) }}" class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                </div>

                <!-- Prix Consultation -->
                <div>
                    <label for="prix_consultation" class="block text-sm font-medium text-neutral-700">Prix par Consultation (en €)</label>
                    <input type="number" step="0.01" name="prix_consultation" id="prix_consultation" value="{{ old('prix_consultation', $doctor->prix_consultation) }}" class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">
                </div>

                <!-- Adresse -->
                <div class="md:col-span-2">
                    <label for="address" class="block text-sm font-medium text-neutral-700">Adresse</label>
                    <textarea name="address" id="address" rows="3" class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm">{{ old('address', $doctor->address) }}</textarea>
                </div>
            </div>

            <div class="mt-8 flex justify-end">
                <button type="submit" class="bg-primary-600 text-white px-4 py-2 rounded-md hover:bg-primary-700 transition">Mettre à jour</button>
            </div>
        </form>
    </div>
</x-app-layout>