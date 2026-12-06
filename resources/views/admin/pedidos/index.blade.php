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
                    <x-pedido-card :pedido="$pedido" :mostrar-cliente="true">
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
                    </x-pedido-card>
                @empty
                    <p class="text-gray-500">Todavía no hay pedidos.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>