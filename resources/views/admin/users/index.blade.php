<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Administración de usuarios</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if (session('status'))
                    <div class="mb-4 rounded-md bg-green-50 p-4 text-sm text-green-700">{{ session('status') }}</div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 rounded-md bg-red-50 p-4 text-sm text-red-700">{{ $errors->first() }}</div>
                @endif

                <div class="mb-8 rounded-lg border border-gray-200 bg-gray-50 p-5">
                    <h3 class="mb-4 text-lg font-medium text-black-900">Crear nuevo usuario</h3>
                    <form method="POST" action="{{ route('admin.users.store') }}" class="grid gap-4 md:grid-cols-2">
                        @csrf
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Nombre</label>
                            <input id="name" name="name" type="text" value="{{ old('name') }}" required class="mt-1 block w-full rounded border-gray-300">
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">Correo electrónico</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required class="mt-1 block w-full rounded border-gray-300">
                        </div>
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700">Contraseña</label>
                            <input id="password" name="password" type="password" required class="mt-1 block w-full rounded border-gray-300">
                        </div>
                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirmar contraseña</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" required class="mt-1 block w-full rounded border-gray-300">
                        </div>
                        <div>
                            <label for="role" class="block text-sm font-medium text-gray-700">Rol</label>
                            <select id="role" name="role" class="mt-1 block w-full rounded border-gray-300">
                                <option value="0" @selected(old('role') === '0')>Usuario común</option>
                                <option value="1" @selected(old('role') === '1')>Administrador</option>
                            </select>
                        </div>
                        <div class="flex items-end">
                            <button class="rounded bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">Crear usuario</button>
                        </div>
                    </form>
                </div>

                <p class="mb-6 text-sm text-gray-600">También podés cambiar el rol de las cuentas existentes.</p>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-left">
                        <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                            <tr><th class="px-4 py-3">Nombre</th><th class="px-4 py-3">Correo</th><th class="px-4 py-3">Rol</th><th class="px-4 py-3">Acciones</th></tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 text-sm text-gray-700">
                            @foreach ($users as $user)
                                <tr>
                                    <td class="px-4 py-3">{{ $user->name }}</td>
                                    <td class="px-4 py-3">{{ $user->email }}</td>
                                    <td class="px-4 py-3">
                                        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="flex gap-2">
                                            @csrf
                                            @method('PUT')
                                            <select name="role" class="rounded border-gray-300 text-sm">
                                                <option value="1" @selected($user->isAdmin())>Administrador</option>
                                                <option value="0" @selected(! $user->isAdmin())>Usuario común</option>
                                            </select>
                                        </form>
                                    </td>
                                    <td class="px-4 py-3">
                                        @if ($user->is(auth()->user()))
                                            <span class="text-xs text-gray-500">Tu cuenta</span>
                                        @else
                                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('¿Querés eliminar a {{ $user->name }}? Esta acción no se puede deshacer.');">
                                                @csrf
                                                @method('DELETE')
                                                <button class="rounded bg-red-600 px-3 py-1 text-xs text-white hover:bg-red-700">Eliminar</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
