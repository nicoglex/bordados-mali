<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar pedido</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('pedidos.update', $pedido) }}"
                    enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="nombre" value="Nombre del pedido" />
                        <x-text-input id="nombre" name="nombre" class="block mt-1 w-full"
                            :value="old('nombre', $pedido->nombre)" maxlength="255" required />
                        <x-input-error :messages="$errors->get('nombre')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="fecha_entrega" value="Fecha de entrega (opcional)" />
                        <x-text-input id="fecha_entrega" type="date" name="fecha_entrega"
                            class="block mt-1"
                            :value="old('fecha_entrega', $pedido->fecha_entrega?->format('Y-m-d'))" />
                        <x-input-error :messages="$errors->get('fecha_entrega')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label value="Prendas (cantidad de cada tipo)" />
                        <div class="mt-2 grid grid-cols-2 gap-4">
                            @foreach ($tipos as $tipo)
                                <div class="flex items-center justify-between border rounded-md p-3">
                                    <label for="prenda-{{ $tipo->id }}">{{ $tipo->nombre }}</label>
                                    <input id="prenda-{{ $tipo->id }}" type="number" min="0" max="9999" required
                                        name="prendas[{{ $tipo->id }}]"
                                        value="{{ old('prendas.' . $tipo->id, $cantidades->get($tipo->id, 0)) }}"
                                        class="w-20 border-gray-300 rounded-md shadow-sm">
                                </div>
                            @endforeach
                        </div>
                        <x-input-error :messages="$errors->get('prendas')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label value="Logos del pedido" />

                        @foreach ($pedido->logos as $logo)
                            <div class="mt-3 border rounded-md p-3 space-y-3">
                                <div>
                                    <label class="text-sm text-gray-700">Nombre del logo</label>
                                    <input type="text" name="logos[{{ $logo->id }}][nombre]" required maxlength="255"
                                        value="{{ old('logos.' . $logo->id . '.nombre', $logo->nombre) }}"
                                        class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                                </div>
                                <div>
                                    <label class="text-sm text-gray-700">Ubicación en la prenda</label>
                                    <input type="text" name="logos[{{ $logo->id }}][ubicacion]" required maxlength="255"
                                        value="{{ old('logos.' . $logo->id . '.ubicacion', $logo->ubicacion) }}"
                                        class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                                </div>
                                <div>
                                    <label class="text-sm text-gray-700">Imagen del logo (máx. 2 MB)</label>
                                    @if ($logo->imagen)
                                        <img src="{{ asset('storage/' . $logo->imagen) }}"
                                            alt="{{ $logo->nombre }}"
                                            class="h-16 w-16 object-cover rounded border my-1">
                                        <p class="text-xs text-gray-500">Sube otra solo si quieres reemplazarla.</p>
                                    @endif
                                    <input type="file" accept="image/*"
                                        name="logos[{{ $logo->id }}][imagen]"
                                        onchange="if (this.files[0] && this.files[0].size > 2 * 1024 * 1024) { alert('La imagen no debe pesar más de 2 MB.'); this.value = ''; }"
                                        class="block mt-1 w-full text-sm">
                                </div>
                                @if ($pedido->logos->count() > 1)
                                    <label class="flex items-center gap-2 text-sm text-red-600">
                                        <input type="checkbox" name="logos[{{ $logo->id }}][eliminar]" value="1">
                                        Quitar este logo
                                    </label>
                                @endif
                            </div>
                        @endforeach

                        @foreach ($errors->get('logos.*') as $mensajes)
                            @foreach ($mensajes as $mensaje)
                                <p class="mt-2 text-sm text-red-600">{{ $mensaje }}</p>
                            @endforeach
                        @endforeach
                        <x-input-error :messages="$errors->get('logos')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="notas" value="Notas (opcional)" />
                        <textarea id="notas" name="notas" rows="3" maxlength="1000"
                            class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">{{ old('notas', $pedido->notas) }}</textarea>
                        <x-input-error :messages="$errors->get('notas')" class="mt-2" />
                    </div>

                    <div class="flex items-center gap-4">
                        <x-primary-button>Guardar cambios</x-primary-button>
                        <a href="{{ route('pedidos.index') }}" class="text-sm text-gray-600">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>