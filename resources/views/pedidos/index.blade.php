<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Mis pedidos</h2>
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
                    <x-pedido-card :pedido="$pedido">
                        <a href="{{ route('pedidos.show', $pedido) }}" class="text-sm text-blue-600">Ver detalle</a>
                        @if ($pedido->estado === 'pendiente')
                            <a href="{{ route('pedidos.edit', $pedido) }}" class="text-sm text-blue-600">Editar</a>
                        @endif
                    </x-pedido-card>
                @empty
                    <p class="text-gray-500">Todavía no tienes pedidos.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>