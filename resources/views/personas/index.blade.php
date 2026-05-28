<x-app-layout>
    <div class="py-6 sm:py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 px-4">
            <div class="bg-white shadow-xl sm:rounded-lg overflow-hidden">
                <div class="p-6 sm:p-8 bg-white border-b border-gray-200">
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
                        <h2 class="text-2xl sm:text-3xl font-bold text-gray-900">
                            Gestión de Personas
                        </h2>
                        <a href="{{ route('personas.create') }}"
                           class="w-full sm:w-auto bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-3 px-6 rounded-lg text-center transition duration-200 shadow-md">
                            + Crear Persona
                        </a>
                    </div>

                    @if(session('message'))
                        <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg text-sm sm:text-base">
                            {{ session('message') }}
                        </div>
                    @endif

                    <!-- VISTA MÓVIL: Tarjetas -->
                    <div class="sm:hidden space-y-4">
                        @forelse($personas as $p)
                            <div class="bg-gray-50 border border-gray-200 rounded-lg p-5 shadow-sm">
                                <div class="flex justify-between items-start mb-3">
                                    <div>
                                        <p class="font-semibold text-lg text-gray-900">
                                            {{ $p->nombre }} {{ $p->apellido }}
                                        </p>
                                        <p class="text-gray-600 text-sm">{{ $p->email }}</p>
                                    </div>
                                </div>
                                <div class="flex gap-3 mt-4">
                                    <a href="{{ route('personas.edit', $p->id) }}"
                                       class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-center py-2 rounded-md text-sm font-medium transition">
                                        Editar
                                    </a>
                                    <form action="{{ route('personas.destroy', $p->id) }}" method="POST"
                                          onsubmit="return confirm('¿Seguro que deseas eliminar a {{ $p->nombre }}?')"
                                          class="flex-1">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="w-full bg-red-600 hover:bg-red-700 text-white py-2 rounded-md text-sm font-medium transition">
                                            Eliminar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-12 text-gray-500">
                                <p class="text-lg">No hay personas registradas</p>
                                <a href="{{ route('personas.create') }}" class="text-indigo-600 underline mt-2 inline-block">
                                    ¡Crea la primera!
                                </a>
                            </div>
                        @endforelse
                    </div>

                    <!-- VISTA ESCRITORIO: Tabla (se oculta en móvil) -->
                    <div class="hidden sm:block overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                                        Nombre
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                                        Apellido
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                                        Email
                                    </th>
                                    <th class="px-6 py-4 text-right text-xs font-bold text-gray-700 uppercase tracking-wider">
                                        Acciones
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($personas as $p)
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            {{ $p->nombre }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                            {{ $p->apellido }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                            {{ $p->email }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <a href="{{ route('personas.edit', $p->id) }}"
                                               class="text-indigo-600 hover:text-indigo-900 font-medium mr-4">
                                                Editar
                                            </a>
                                            <form action="{{ route('personas.destroy', $p->id) }}" method="POST" class="inline">
                                                @csrf @method('DELETE')
                                                <button type="submit"
                                                        onclick="return confirm('¿Seguro que deseas eliminar a {{ $p->nombre }}?')"
                                                        class="text-red-600 hover:text-red-900 font-medium">
                                                    Eliminar
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                                            <p class="text-lg">No hay personas registradas</p>
                                            <a href="{{ route('personas.create') }}" class="text-indigo-600 underline">
                                                ¡Crea la primera!
                                            </a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>