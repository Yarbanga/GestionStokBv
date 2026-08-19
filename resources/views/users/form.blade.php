<x-app-layout>
    <x-slot name="header">{{ $user->exists ? 'Modifier l\'utilisateur' : 'Nouvel utilisateur' }}</x-slot>

    <div class="bg-white rounded-lg border border-gray-200 p-6 max-w-xl">
        <form method="POST" action="{{ $user->exists ? route('users.update', $user) : route('users.store') }}" class="space-y-4">
            @csrf
            @if ($user->exists) @method('PUT') @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <x-input-label for="name" value="Nom" />
                    <x-text-input id="name" name="name" class="mt-1 block w-full" value="{{ old('name', $user->name) }}" required autofocus />
                    <x-input-error :messages="$errors->get('name')" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="email" value="Email" />
                    <x-text-input type="email" id="email" name="email" class="mt-1 block w-full" value="{{ old('email', $user->email) }}" required />
                    <x-input-error :messages="$errors->get('email')" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="phone" value="Téléphone" />
                    <x-text-input id="phone" name="phone" class="mt-1 block w-full" value="{{ old('phone', $user->phone) }}" />
                </div>
                <div>
                    <x-input-label for="role" value="Rôle" />
                    <select id="role" name="role" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                        @foreach ($roles as $role)
                            <option value="{{ $role->name }}" @selected(old('role', $user->roles->first()->name ?? '') == $role->name)>{{ $role->name }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('role')" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="password" :value="$user->exists ? 'Nouveau mot de passe (optionnel)' : 'Mot de passe'" />
                    <x-text-input type="password" id="password" name="password" class="mt-1 block w-full" :required="! $user->exists" />
                    <x-input-error :messages="$errors->get('password')" class="mt-1" />
                </div>
            </div>

            @if ($user->exists)
            <label class="flex items-center gap-2 text-sm text-gray-600">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $user->is_active) ? 'checked' : '' }} class="rounded border-gray-300 text-emerald-600 shadow-sm">
                Compte actif
            </label>
            @endif

            <div class="flex items-center gap-3 pt-2">
                <x-primary-button>Enregistrer</x-primary-button>
                <a href="{{ route('users.index') }}" class="text-sm text-gray-500 hover:underline">Annuler</a>
            </div>
        </form>
    </div>
</x-app-layout>
