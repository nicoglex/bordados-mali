<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Nuevo pedido</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('pedidos.store') }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    @isset($clientes)
                        <div x-data="{ cliente: '{{ old('cliente_id') }}' }" class="border rounded-md p-4 space-y-4">
                            <div>
                                <x-input-label for="cliente_id" value="Cliente" />
                                <select id="cliente_id" name="cliente_id" x-model="cliente"
                                    class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                                    <option value="">+ Cliente nuevo</option>
                                    @foreach ($clientes as $cliente)
                                        <option value="{{ $cliente->id }}">{{ $cliente->name }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('cliente_id')" class="mt-2" />
                            </div>

                            <div x-show="cliente === ''" class="space-y-4">
                                <div>
                                    <x-input-label for="cliente_nuevo_nombre" value="Nombre del cliente nuevo" />
                                    <x-text-input id="cliente_nuevo_nombre" name="cliente_nuevo_nombre"
                                        class="block mt-1 w-full" :value="old('cliente_nuevo_nombre')"
                                        maxlength="255" x-bind:required="cliente === ''" />
                                    <x-input-error :messages="$errors->get('cliente_nuevo_nombre')" class="mt-2" />
                                </div>
                                <div>
                                    <x-input-label for="cliente_nuevo_email" value="Correo del cliente nuevo" />
                                    <x-text-input id="cliente_nuevo_email" type="email" name="cliente_nuevo_email"
                                        class="block mt-1 w-full" :value="old('cliente_nuevo_email')"
                                        maxlength="255" x-bind:required="cliente === ''" />
                                    <x-input-error :messages="$errors->get('cliente_nuevo_email')" class="mt-2" />
                                </div>
                                <div>
                                    <x-input-label for="cliente_nuevo_telefono" value="Teléfono (opcional)" />
                                    <x-text-input id="cliente_nuevo_telefono" type="tel" name="cliente_nuevo_telefono"
                                        class="block mt-1 w-full" :value="old('cliente_nuevo_telefono')"
                                        maxlength="20" />
                                    <x-input-error :messages="$errors->get('cliente_nuevo_telefono')" class="mt-2" />
                                </div>
                            </div>
                        </div>
                    @endisset

                    <div>
                        <x-input-label for="nombre" value="Nombre del pedido" />
                        <x-text-input id="nombre" name="nombre" class="block mt-1 w-full"
                            :value="old('nombre')" maxlength="255" required />
                        <x-input-error :messages="$errors->get('nombre')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="fecha_entrega" value="Fecha de entrega (opcional)" />
                        <x-text-input id="fecha_entrega" type="date" name="fecha_entrega"
                            class="block mt-1" :value="old('fecha_entrega')"
                            min="{{ now()->format('Y-m-d') }}" />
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
                                        value="{{ old('prendas.' . $tipo->id, 0) }}"
                                        class="w-20 border-gray-300 rounded-md shadow-sm">
                                </div>
                            @endforeach
                        </div>
                        <x-input-error :messages="$errors->get('prendas')" class="mt-2" />
                    </div>

                    <div x-data="{ logos: [{}] }">
                        <x-input-label value="Logos del pedido" />

                        <template x-for="(logo, index) in logos" :key="index">
                            <div class="mt-3 border rounded-md p-3 space-y-3">
                                <div>
                                    <label class="text-sm text-gray-700">Nombre del logo</label>
                                    <input type="text" :name="`logos[${index}][nombre]`" required maxlength="255"
                                        class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                                </div>
                                <div>
                                    <label class="text-sm text-gray-700">Ubicación en la prenda</label>
                                    <input type="text" :name="`logos[${index}][ubicacion]`" required maxlength="255"
                                        placeholder="Pecho izquierdo, espalda, frente de gorra..."
                                        class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                                </div>
                                <div>
                                    <label class="text-sm text-gray-700">Imagen del logo (máx. 2 MB)</label>
                                    <input type="file" accept="image/*" :name="`logos[${index}][imagen]`"
                                        onchange="if (this.files[0] && this.files[0].size > 2 * 1024 * 1024) { alert('La imagen no debe pesar más de 2 MB.'); this.value = ''; }"
                                        class="block mt-1 w-full text-sm">
                                </div>
                                <button type="button" @click="logos.splice(index, 1)" x-show="logos.length > 1"
                                    class="text-sm text-red-600">Quitar logo</button>
                            </div>
                        </template>

                        <button type="button" @click="logos.push({})"
                            class="mt-3 text-sm text-blue-600">+ Agregar otro logo</button>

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
                            class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">{{ old('notas') }}</textarea>
                        <x-input-error :messages="$errors->get('notas')" class="mt-2" />
                    </div>

                    <x-primary-button>Registrar pedido</x-primary-button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>