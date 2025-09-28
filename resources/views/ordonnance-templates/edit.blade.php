<x-app-layout>
    <x-slot name="title">
        Modifier le Modèle d'Ordonnance
    </x-slot>

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-neutral-800">Modifier le modèle : {{ $template->name }}</h1>
        <a href="{{ route('ordonnance-templates.index') }}" class="text-primary-600 hover:text-primary-800 transition-colors duration-300">&larr; Retour à la liste</a>
    </div>

    <div class="bg-white p-8 rounded-lg shadow-md max-w-4xl mx-auto">
        <form action="{{ route('ordonnance-templates.update', $template) }}" method="POST" class="space-y-8">
            @csrf
            @method('PUT')

            {{-- Template Details --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <x-form-group
                    name="name"
                    label="Nom du modèle"
                    type="text"
                    value="{{ old('name', $template->name) }}"
                    required="true"
                />
                <x-form-group
                    name="description"
                    label="Description"
                    type="textarea"
                    value="{{ old('description', $template->description) }}"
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
                    <h4 class="text-lg font-semibold text-neutral-700 mb-3">Médicaments du modèle</h4>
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
            @else
                <p class="text-center text-neutral-500 py-8">Aucun médicament dans ce modèle pour le moment.</p>
            @endif

            {{-- Final Submit Button --}}
            <div class="mt-8 flex justify-end border-t border-neutral-200 pt-6">
                 <a href="{{ route('ordonnance-templates.index') }}" class="mr-4 text-sm font-medium text-neutral-600 hover:text-neutral-800 transition-colors duration-300 self-center">Annuler</a>
                <x-action-button type="submit" color="primary" text="Mettre à jour le Modèle" />
            </div>
        </form>
    </div>
</x-app-layout>