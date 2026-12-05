<x-app-layout>
    <x-slot name="header">
    <div class="flex justify-between items-center">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Todos los pedidos</h2>
        <a href="{{ route('pedidos.create') }}"
            class="px-4 py-2 bg-blue-600 text-white rounded-md text-sm">Nuevo pedido</a>
    </div>
</x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded-md">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                @forelse ($pedidos as $pedido)
                    <div class="border-b py-4 last:border-0">
                        <div class="flex justify-between">
                            <span class="font-semibold">{{ $pedido->nombre }}</span>
                            <span class="text-sm font-semibold {{ $pedido->estado === 'listo' ? 'text-green-600' : 'text-yellow-600' }}">
                                {{ ucfirst($pedido->estado) }}
                            </span>
                        </div>

                        <div class="text-sm text-gray-600">
                            Cliente: {{ $pedido->cliente->name }}
                            @if ($pedido->cliente->telefono)
                                ({{ $pedido->cliente->telefono }})
                            @endif
                        </div>

                        <div class="text-sm text-gray-600">
                            {{ $pedido->tiposPrenda->map(fn ($t) => $t->pivot->cantidad . ' ' . $t->nombre)->join(', ') }}
                        </div>

                        <div class="text-sm text-gray-500">
                            Entrega: {{ $pedido->fecha_entrega?->format('d/m/Y') ?? 'Sin fecha' }}
                        </div>

                        @if ($pedido->notas)
                            <div class="text-sm text-gray-500">Notas: {{ $pedido->notas }}</div>
                        @endif

                        <div class="mt-2 flex items-center gap-2">
                            <span class="text-sm text-gray-500">Logos: {{ $pedido->logos->count() }}</span>
                            @foreach ($pedido->logos as $logo)
                                @if ($logo->imagen)
                                    <img src="{{ asset('storage/' . $logo->imagen) }}" alt="{{ $logo->nombre }}"
                                        title="{{ $logo->nombre }} ({{ $logo->ubicacion }})"
                                        class="h-12 w-12 object-cover rounded border">
                                @endif
                            @endforeach
                        </div>

                        <div class="mt-3 flex items-center gap-4">
                            <a href="{{ route('pedidos.show', $pedido) }}" class="text-sm text-blue-600">Ver detalle</a>
                            @if ($pedido->estado === 'pendiente')
                                <form method="POST" action="{{ route('admin.pedidos.listo', $pedido) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-sm text-green-600">Marcar como listo</button>
                                </form>
                            @endif

                            <form method="POST" action="{{ route('pedidos.destroy', $pedido) }}"
                                onsubmit="return confirm('¿Seguro que quieres eliminar este pedido?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm text-red-600">Eliminar</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500">Todavía no hay pedidos.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>