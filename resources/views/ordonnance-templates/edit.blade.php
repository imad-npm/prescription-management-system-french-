<x-app-layout>
    <x-slot name="title">
        Modifier le Modèle d'Ordonnance
    </x-slot>

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-neutral-800">Modifier le modèle : {{ $ordonnanceTemplate->name }}</h1>
        <a href="{{ route('ordonnance-templates.index') }}" class="text-primary-600 hover:text-primary-800 transition-colors duration-300">&larr; Retour à la liste</a>
    </div>

    <div class="bg-white p-8 rounded-lg shadow-md max-w-4xl mx-auto">
        <form action="{{ route('ordonnance-templates.update', $ordonnanceTemplate) }}" method="POST" class="space-y-8">
            @csrf
            @method('PUT')

            {{-- Template Details --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <x-form-group
                    name="name"
                    label="Nom du modèle"
                    type="text"
                    value="{{ old('name', $ordonnanceTemplate->name) }}"
                    required="true"
                />
                <x-form-group
                    name="description"
                    label="Description"
                    type="textarea"
                    value="{{ old('description', $ordonnanceTemplate->description) }}"
                />
            </div>

            {{-- Final Submit Button --}}
            <div class="mt-8 flex justify-end border-t border-neutral-200 pt-6">
                 <a href="{{ route('ordonnance-templates.index') }}" class="mr-4 text-sm font-medium text-neutral-600 hover:text-neutral-800 transition-colors duration-300 self-center">Annuler</a>
                <x-action-button type="submit" color="primary" text="Mettre à jour le Modèle" />
            </div>
        </form>
    </div>
</x-app-layout>