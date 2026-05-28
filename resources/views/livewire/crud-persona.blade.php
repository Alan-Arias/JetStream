<div>
    {{-- Mensajes flash --}}
    @if(session()->has('message'))
        <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
            {{ session('message') }}
        </div>
    @endif

    {{-- Botón Crear Nueva Persona --}}
    <div class="mb-6">
        <x-button wire:click="$set('isOpen', true)" class="bg-indigo-600">
            Crear Nueva Persona
        </x-button>
    </div>

    {{-- Modal (tu formulario) --}}
    @if($isOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto">
            <div class="fixed inset-0 bg-black bg-opacity-50" wire:click="$set('isOpen', false)"></div>

            <div class="relative bg-white rounded-lg shadow-xl max-w-2xl w-full mx-4 p-8">
                <h3 class="text-2xl font-bold mb-6">
                    {{ $persona_id ? 'Editar Persona' : 'Crear Nueva Persona' }}
                </h3>

                <form wire:submit.prevent="store">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <x-label for="nombre" value="Nombre" />
                            <x-input id="nombre" type="text" class="mt-1 block w-full" wire:model.live="nombre" />
                            <x-input-error for="nombre" class="mt-2" />
                        </div>
                        <div>
                            <x-label for="apellido" value="Apellido" />
                            <x-input id="apellido" type="text" class="mt-1 block w-full" wire:model.live="apellido" />
                            <x-input-error for="apellido" class="mt-2" />
                        </div>
                        <div class="md:col-span-2">
                            <x-label for="email" value="Email" />
                            <x-input id="email" type="email" class="mt-1 block w-full" wire:model.live="email" />
                            <x-input-error for="email" class="mt-2" />
                        </div>
                    </div>

                    <div class="mt-8 flex justify-end gap-4">
                        <x-button type="submit">
                            {{ $persona_id ? 'Actualizar' : 'Guardar' }}
                        </x-button>
                        <x-secondary-button wire:click="$set('isOpen', false)">
                            Cancelar
                        </x-secondary-button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Tabla de personas (tu tabla original) --}}
    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nombre</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Apellido</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Acciones</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($personas as $persona)
                    <tr>
                        <td class="px-6 py-4">{{ $persona->nombre }}</td>
                        <td class="px-6 py-4">{{ $persona->apellido }}</td>
                        <td class="px-6 py-4">{{ $persona->email }}</td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <x-secondary-button wire:click="edit({{ $persona->id }})">Editar</x-secondary-button>
                            <x-danger-button wire:click="delete({{ $persona->id }})"
                                onclick="return confirm('¿Seguro?')">
                                Eliminar
                            </x-danger-button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-center text-gray-500">No hay personas</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>