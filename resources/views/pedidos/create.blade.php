<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Nuevo pedido</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('pedidos.store') }}" class="space-y-6">
                    @csrf

                    <div>
                        <x-input-label for="nombre" value="Nombre del pedido" />
                        <x-text-input id="nombre" name="nombre" class="block mt-1 w-full"
                            :value="old('nombre')" required />
                        <x-input-error :messages="$errors->get('nombre')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="fecha_entrega" value="Fecha de entrega (opcional)" />
                        <x-text-input id="fecha_entrega" type="date" name="fecha_entrega"
                            class="block mt-1" :value="old('fecha_entrega')" />
                        <x-input-error :messages="$errors->get('fecha_entrega')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label value="Prendas (cantidad de cada tipo)" />
                        <div class="mt-2 grid grid-cols-2 gap-4">
                            @foreach ($tipos as $tipo)
                                <div class="flex items-center justify-between border rounded-md p-3">
                                    <label for="prenda-{{ $tipo->id }}">{{ $tipo->nombre }}</label>
                                    <input id="prenda-{{ $tipo->id }}" type="number" min="0"
                                        name="prendas[{{ $tipo->id }}]"
                                        value="{{ old('prendas.' . $tipo->id, 0) }}"
                                        class="w-20 border-gray-300 rounded-md shadow-sm">
                                </div>
                            @endforeach
                        </div>
                        <x-input-error :messages="$errors->get('prendas')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="notas" value="Notas (opcional)" />
                        <textarea id="notas" name="notas" rows="3"
                            class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">{{ old('notas') }}</textarea>
                        <x-input-error :messages="$errors->get('notas')" class="mt-2" />
                    </div>

                    <x-primary-button>Registrar pedido</x-primary-button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>