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
                    <div class="border-b py-3 last:border-0">
                        <div class="flex justify-between">
                            <span class="font-semibold">{{ $pedido->nombre }}</span>
                            <span class="text-sm">{{ ucfirst($pedido->estado) }}</span>
                        </div>
                        <div class="text-sm text-gray-600">
                            {{ $pedido->tiposPrenda->map(fn ($t) => $t->pivot->cantidad . ' ' . $t->nombre)->join(', ') }}
                        </div>
                        <div class="text-sm text-gray-500">
                            Entrega: {{ $pedido->fecha_entrega?->format('d/m/Y') ?? 'Sin fecha' }}
                        </div>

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

                        <div class="mt-2 flex gap-4">
                            <a href="{{ route('pedidos.show', $pedido) }}" class="text-sm text-blue-600">Ver detalle</a>
                            @if ($pedido->estado === 'pendiente')
                                <a href="{{ route('pedidos.edit', $pedido) }}" class="text-sm text-blue-600">Editar</a>
                            @endif
                        </div>

                    </div>
                @empty
                    <p class="text-gray-500">Todavía no tienes pedidos.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>