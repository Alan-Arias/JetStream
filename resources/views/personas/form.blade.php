    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 rounded-lg shadow">

                <h2 class="text-2xl font-bold mb-6">
                    {{ $persona->id ? 'Editar' : 'Crear' }} Persona
                </h2>
                <form method="POST"
                      action="{{ $persona->id ? route('personas.update', $persona->id) : route('personas.store') }}">
                    @csrf
                    @if($persona->id)
                        @method('PUT')
                    @endif

                    <div class="grid gap-6 mb-6">

                        <div>
                            <label class="block font-medium text-gray-700">Nombre</label>
                            <input type="text" name="nombre" value="{{ old('nombre', $persona->nombre ?? '') }}"
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                        </div>
                        <div>
                            <label class="block font-medium text-gray-700">Apellido</label>
                            <input type="text" name="apellido" value="{{ old('apellido', $persona->apellido ?? '') }}"
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                        </div>
                        <div>
                            <label class="block font-medium text-gray-700">Email</label>
                            <input type="email" name="email" value="{{ old('email', $persona->email ?? '') }}"
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <button type="submit" class="bg-indigo-600 text-white px-6 py-3 rounded hover:bg-indigo-700">
                            {{ $persona->id ? 'Actualizar' : 'Crear' }} Persona
                        </button>
                        <a href="{{ route('personas.index') }}" class="text-gray-600 underline">
                            Cancelar
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
